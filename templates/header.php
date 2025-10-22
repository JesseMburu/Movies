<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/utils.php';
ensure_session();
$user = current_user();
$avatarUrl = null;
$initial = '';
if ($user) {
    $initial = strtoupper(substr(trim($user['name']), 0, 1));
    if (!empty($user['profile_image'])) {
        $avatarUrl = media_public_path($user['profile_image'], 'assets/images/avatar-fallback.svg');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?></title>
    <link rel="stylesheet" href="<?= asset_url('assets/css/style.css'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<header class="site-header">
    <div class="logo">RAE<span>Stream</span></div>
    <nav class="main-nav">
        <a href="<?= asset_url('index.php'); ?>">Discover</a>
        <a href="<?= asset_url('audio-app.php'); ?>">Audio App</a>
        <?php if ($user): ?>
            <a href="<?= asset_url('upload.php'); ?>">Upload</a>
            <a href="<?= asset_url('dashboard.php'); ?>">Dashboard</a>
        <?php endif; ?>
    </nav>
    <?php if ($user): ?>
        <div class="user-menu" data-user-menu>
            <button class="user-menu__toggle" type="button">
                <span class="avatar">
                    <?php if ($avatarUrl): ?>
                        <img src="<?= e($avatarUrl); ?>" alt="<?= e($user['name']); ?> avatar">
                    <?php else: ?>
                        <span><?= e($initial); ?></span>
                    <?php endif; ?>
                </span>
                <span class="user-name"><?= e($user['name']); ?></span>
                <span class="chevron">▾</span>
            </button>
            <div class="user-menu__dropdown">
                <a href="<?= asset_url('profile.php'); ?>">Profile</a>
                <a href="<?= asset_url('dashboard.php'); ?>">Dashboard</a>
                <hr>
                <a href="<?= asset_url('logout.php'); ?>">Log out</a>
            </div>
        </div>
    <?php else: ?>
        <div class="auth-actions">
            <a class="button ghost" href="<?= asset_url('login.php'); ?>">Log in</a>
            <a class="button" href="<?= asset_url('register.php'); ?>">Join</a>
        </div>
    <?php endif; ?>
</header>
<main class="page-content">
