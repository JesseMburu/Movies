<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/utils.php';

ensure_session();
if ($current = current_user()) {
    $target = $current['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php';
    header('Location: ' . $target);
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Enter both email and password.';
    } else {
        $user = attempt_login($email, $password);
        if ($user) {
            login_user($user);
            $target = $user['role'] === 'admin' ? 'admin/dashboard.php' : 'dashboard.php';
            header('Location: ' . $target);
            exit;
        }
        $error = 'Invalid credentials provided.';
    }
}

include __DIR__ . '/templates/header.php';
?>
<section class="auth-section">
    <div class="auth-card">
        <h1>Welcome back</h1>
        <?php if ($error): ?>
            <div class="alert"><?= e($error); ?></div>
        <?php endif; ?>
        <form method="post" class="auth-form">
            <label>Email
                <input type="email" name="email" value="<?= e($email); ?>" required />
            </label>
            <label>Password
                <input type="password" name="password" required />
            </label>
            <button type="submit" class="button full">Sign in</button>
        </form>
        <p class="auth-switch">No account yet? <a href="<?= asset_url('register.php'); ?>">Join the creators</a></p>
    </div>
</section>
<?php include __DIR__ . '/templates/footer.php'; ?>
