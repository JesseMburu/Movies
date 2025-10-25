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
$currentPath = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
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
<?php
$bodyStyles = [
    "background-color: #050505",
    "background-size: cover",
    "background-repeat: no-repeat",
    "background-attachment: fixed",
    "background-position: center",
];
if (isset($pageBackdrop)) {
    $bodyStyles[] = "background-image: linear-gradient(180deg, rgba(5,5,5,0.85), rgba(5,5,5,0.92)), url('".e($pageBackdrop)."')";
}
?>
<body style="<?= implode('; ', $bodyStyles); ?>">
<header class="site-header">
    <div class="nav-left">
        <div class="logo">RAE<span>Stream</span></div>
        <nav class="main-nav">
            <a class="<?= $currentPath === '' || $currentPath === 'index.php' ? 'active' : ''; ?>" href="<?= asset_url('index.php'); ?>">Home</a>
            <a class="<?= strpos($currentPath, 'movies') !== false ? 'active' : ''; ?>" href="<?= asset_url('index.php#latest'); ?>">Movies</a>
            <a class="<?= $currentPath === 'audio-app.php' ? 'active' : ''; ?>" href="<?= asset_url('audio-app.php'); ?>">TV Shows</a>
            <a class="<?= $currentPath === 'favorites.php' ? 'active' : ''; ?>" href="<?= asset_url($user ? 'favorites.php' : 'login.php'); ?>">My List</a>
        </nav>
    </div>
    <div class="nav-right">
        <form class="nav-search" method="get" action="<?= asset_url('index.php'); ?>">
            <input type="text" name="q" placeholder="Search" value="<?= e($_GET['q'] ?? ''); ?>">
            <button type="submit" aria-label="Search">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M11 4a7 7 0 015.523 11.193l3.642 3.642-1.414 1.414-3.642-3.642A7 7 0 1111 4zm0 2a5 5 0 100 10 5 5 0 000-10z" fill="currentColor"/></svg>
            </button>
        </form>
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
                    <a href="<?= asset_url('favorites.php'); ?>">My List</a>
                    <?php if ($user['role'] === 'admin'): ?>
                        <a href="<?= asset_url('upload.php'); ?>">Upload Title</a>
                        <a href="<?= asset_url('admin/dashboard.php'); ?>">Admin Console</a>
                    <?php endif; ?>
                    <hr>
                    <a href="<?= asset_url('logout.php'); ?>" data-confirm="Are you sure you want to log out?">Log out</a>
                </div>
            </div>
        <?php else: ?>
            <div class="auth-actions">
                <a class="button ghost" href="<?= asset_url('login.php'); ?>">Log in</a>
                <a class="button" href="<?= asset_url('register.php'); ?>">Join</a>
            </div>
        <?php endif; ?>
    </div>
</header>
<main class="page-content">
