<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/media.php';
require_once __DIR__ . '/includes/utils.php';

require_login();

$sessionUser = current_user();
$pdo = getPDO();
$stmt = $pdo->prepare('SELECT id, name, email, role, profile_image, created_at FROM users WHERE id = :id');
$stmt->execute(['id' => $sessionUser['id']]);
$account = $stmt->fetch();

if (!$account) {
    logout_user();
    header('Location: login.php');
    exit;
}

$errors = [];
$success = '';

function absolute_profile_path(?string $relative): ?string
{
    if (!$relative) {
        return null;
    }
    $clean = str_replace('\\', '/', $relative);
    $clean = ltrim($clean, '/');
    return rtrim(PROJECT_ROOT, '/\\') . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $clean);
}

function delete_profile_image(?string $relative): void
{
    $absolute = absolute_profile_path($relative);
    if ($absolute && is_file($absolute)) {
        @unlink($absolute);
    }
}

function store_profile_image(string $field, ?string $existingPath): string
{
    if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return $existingPath ?? '';
    }

    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Uploading the profile image failed.');
    }

    $allowed = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($file['type'], $allowed, true)) {
        throw new RuntimeException('Profile images must be JPG, PNG, or WebP.');
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException('Profile image must be 5MB or smaller.');
    }

    if (!is_dir(UPLOAD_PROFILE_DIR)) {
        mkdir(UPLOAD_PROFILE_DIR, 0775, true);
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = bin2hex(random_bytes(8)) . '.' . $extension;
    $target = rtrim(UPLOAD_PROFILE_DIR, '/\\') . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Unable to store the profile image.');
    }

    $relative = str_replace('\\', '/', $target);
    $root = str_replace('\\', '/', PROJECT_ROOT);
    if (strpos($relative, $root) === 0) {
        $relative = ltrim(substr($relative, strlen($root)), '/');
    }

    if ($existingPath && $existingPath !== $relative) {
        delete_profile_image($existingPath);
    }

    return $relative;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? $account['name']);
    $email = trim($_POST['email'] ?? $account['email']);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $removeAvatar = isset($_POST['remove_avatar']);

    if ($name === '') {
        $errors[] = 'Please provide your name.';
    }

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid email address.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND id != :id');
        $stmt->execute(['email' => $email, 'id' => $account['id']]);
        if ($stmt->fetch()) {
            $errors[] = 'This email is already in use by another account.';
        }
    }

    if ($password !== '') {
        if ($password !== $confirm) {
            $errors[] = 'Password confirmation does not match.';
        } elseif ($message = validate_password_strength($password, $name, $email)) {
            $errors[] = $message;
        }
    }

    $profileImagePath = $account['profile_image'];

    if ($removeAvatar && !$errors) {
        delete_profile_image($profileImagePath);
        $profileImagePath = null;
    }

    if (!$errors) {
        try {
            if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $profileImagePath = store_profile_image('profile_image', $removeAvatar ? null : $profileImagePath);
            }
        } catch (RuntimeException $exception) {
            $errors[] = $exception->getMessage();
        }
    }

    if (!$errors) {
        $fields = [
            'name' => $name,
            'email' => $email,
            'profile_image' => $profileImagePath,
        ];
        if ($password !== '') {
            $fields['password_hash'] = password_hash($password, PASSWORD_BCRYPT, ['cost' => PASSWORD_COST]);
        }

        $setParts = [];
        $params = ['id' => $account['id']];
        foreach ($fields as $column => $value) {
            $setParts[] = "$column = :$column";
            $params[$column] = $value;
        }

        $sql = 'UPDATE users SET ' . implode(', ', $setParts) . ' WHERE id = :id';
        $updateStmt = $pdo->prepare($sql);
        $updateStmt->execute($params);

        $account['name'] = $name;
        $account['email'] = $email;
        $account['profile_image'] = $profileImagePath;

        ensure_session();
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['email'] = $email;
        $_SESSION['user']['profile_image'] = $profileImagePath;

        $success = 'Profile updated successfully.';
    }
}

$catalog = fetch_media_for_user($account['id']);
$totalTitles = count($catalog);
$withAudio = count(array_filter($catalog, fn ($item) => !empty($item['audio_path'])));
$recentUploads = array_slice($catalog, 0, 5);

$avatarPublic = $account['profile_image']
    ? media_public_path($account['profile_image'], 'assets/images/avatar-fallback.svg')
    : asset_url('assets/images/avatar-fallback.svg');

include __DIR__ . '/templates/header.php';
?>
<section class="profile-section">
    <div class="profile-grid">
        <div class="profile-card">
            <h1>Your profile</h1>
            <p class="helper">Update your creator details so curators can connect and audiences can spot your work.</p>

            <?php if ($success): ?>
                <div class="alert success"><?= e($success); ?></div>
            <?php endif; ?>

            <?php if ($errors): ?>
                <div class="alert danger">
                    <?php foreach ($errors as $error): ?>
                        <p><?= e($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form class="profile-form" method="post" enctype="multipart/form-data" data-confirm="Save these profile changes?">
                <div class="profile-avatar">
                    <div class="profile-avatar__preview">
                        <img src="<?= e($avatarPublic); ?>" alt="Profile photo">
                    </div>
                    <div class="profile-avatar__actions">
                        <label class="button ghost small">
                            <input type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp" hidden>
                            Upload new photo
                        </label>
                        <?php if ($account['profile_image']): ?>
                            <label class="remove-option">
                                <input type="checkbox" name="remove_avatar" value="1">
                                Remove current photo
                            </label>
                        <?php endif; ?>
                        <span class="note">JPG, PNG or WebP, up to 5MB.</span>
                    </div>
                </div>

                <div class="form-grid">
                    <label>Full name
                        <input type="text" name="name" value="<?= e($account['name']); ?>" required>
                    </label>
                    <label>Email
                        <input type="email" name="email" value="<?= e($account['email']); ?>" required>
                    </label>
                </div>

                <div class="form-grid">
                    <label>New password
                        <input type="password" name="password" placeholder="Leave blank to keep current">
                    </label>
                    <label>Confirm new password
                        <input type="password" name="confirm_password" placeholder="Repeat new password">
                    </label>
                </div>

                <button type="submit" class="button full">Save changes</button>
            </form>
        </div>

        <div class="profile-card">
            <h2>Catalogue summary</h2>
            <div class="profile-stats">
                <div>
                    <span class="value"><?= $totalTitles; ?></span>
                    <span class="label">Total titles</span>
                </div>
                <div>
                    <span class="value"><?= $withAudio; ?></span>
                    <span class="label">Audio editions</span>
                </div>
            </div>
            <p class="helper">Each upload should meet Netflix-grade delivery specs for bitrate, resolution, and audio mastering.</p>
            <div class="profile-actions">
                <a class="button" href="<?= asset_url('upload.php'); ?>">Upload a new title</a>
                <a class="button ghost" href="<?= asset_url('dashboard.php'); ?>">Open dashboard</a>
            </div>
        </div>
    </div>

    <div class="profile-card">
        <h2>Recent uploads</h2>
        <?php if (!$recentUploads): ?>
            <p class="empty-state">You have not uploaded any titles yet. Share your first cinema-grade story.</p>
        <?php else: ?>
            <div class="profile-list">
                <?php foreach ($recentUploads as $media): ?>
                    <article class="profile-list-item">
                        <div class="thumb" style="background-image: url('<?= e(media_public_path($media['cover_path'], 'assets/images/fallback-cover.svg')); ?>');"></div>
                        <div class="info">
                            <h3><a href="<?= asset_url('watch.php?id=' . $media['id']); ?>"><?= e($media['title']); ?></a></h3>
                            <p><?= e($media['description']); ?></p>
                            <span class="meta">Published <?= format_date($media['created_at']); ?> · <?= format_duration($media['duration_minutes']); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php include __DIR__ . '/templates/footer.php'; ?>
