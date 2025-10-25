<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/utils.php';

ensure_session();
if (current_user()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = 'Please fill out all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Enter a valid email address.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } elseif ($message = validate_password_strength($password, $name, $email)) {
        $error = $message;
    } else {
        try {
            $user = register_user($name, $email, $password);
            login_user($user);
            header('Location: dashboard.php');
            exit;
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
    }
}

include __DIR__ . '/templates/header.php';
?>
<section class="auth-section">
    <div class="auth-card">
        <h1>Create your studio account</h1>
        <?php if ($error): ?>
            <div class="alert"><?= e($error); ?></div>
        <?php endif; ?>
        <form method="post" class="auth-form">
            <label>Full name
                <input type="text" name="name" value="<?= e($name); ?>" required />
            </label>
            <label>Email
                <input type="email" name="email" value="<?= e($email); ?>" required />
            </label>
            <label>Password
                <input type="password" name="password" required />
            </label>
            <label>Confirm password
                <input type="password" name="confirm" required />
            </label>
            <button type="submit" class="button full">Create account</button>
        </form>
        <p class="auth-switch">Already streaming? <a href="<?= asset_url('login.php'); ?>">Log in</a></p>
    </div>
</section>
<?php include __DIR__ . '/templates/footer.php'; ?>
