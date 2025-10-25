<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/media.php';
require_once __DIR__ . '/includes/favorites.php';
require_once __DIR__ . '/includes/utils.php';

ensure_session();
require_login();
$currentUser = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mediaId = isset($_POST['media_id']) ? (int) $_POST['media_id'] : 0;
    $intent = $_POST['intent'] ?? 'add';
    $redirect = $_POST['redirect_to'] ?? 'favorites.php';
    if ($redirect === '' || str_contains($redirect, '://')) {
        $redirect = 'favorites.php';
    }

    if ($mediaId > 0) {
        if ($intent === 'remove') {
            remove_from_favorites((int) $currentUser['id'], $mediaId);
        } else {
            add_to_favorites((int) $currentUser['id'], $mediaId);
        }
    }
    header('Location: ' . $redirect);
    exit;
}

$favorites = fetch_user_favorites((int) $currentUser['id']);
$pageBackdrop = $favorites ? media_public_path($favorites[0]['cover_path'], 'assets/images/fallback-cover.svg') : asset_url('assets/images/fallback-cover.svg');

include __DIR__ . '/templates/header.php';
?>

<section class="cinema-hero my-list-hero">
    <div class="cinema-hero__media" style="background-image: url('<?= e($pageBackdrop); ?>');">
        <div class="cinema-hero__overlay"></div>
    </div>
    <div class="cinema-hero__content">
        <div class="meta-badges">
            <span class="pill">My List</span>
        </div>
        <h1><?= e($currentUser['name']); ?>'s favorites</h1>
        <p>Quickly jump back into the stories you saved. Add or remove titles from this board anywhere on the platform.</p>
        <div class="hero-meta">
            <span><?= count($favorites); ?> titles curated</span>
        </div>
    </div>
</section>

<section class="media-grid">
    <div class="section-heading">
        <div>
            <p class="eyebrow">My List</p>
            <h2>Saved films &amp; shows</h2>
        </div>
    </div>
    <?php if (empty($favorites)): ?>
        <p class="empty-state">You have no saved titles. Browse the home page and tap "Add to list" on anything that catches your eye.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($favorites as $media): ?>
                <article class="media-card">
                    <div class="media-card__cover" style="background-image: url('<?= e(media_public_path($media['cover_path'], 'assets/images/fallback-cover.svg')); ?>');"></div>
                    <div class="media-card__body">
                        <h3><?= e($media['title']); ?></h3>
                        <p><?= e($media['description']); ?></p>
                        <div class="meta">
                            <span><?= e($media['creator_name']); ?></span>
                            <span><?= format_date($media['created_at']); ?></span>
                        </div>
                        <div class="card-actions">
                            <a class="button ghost" href="<?= asset_url('watch.php?id=' . $media['id']); ?>">Watch</a>
                            <form class="favorite-toggle active" method="post" action="<?= asset_url('favorites.php'); ?>">
                                <input type="hidden" name="media_id" value="<?= (int) $media['id']; ?>">
                                <input type="hidden" name="intent" value="remove">
                                <input type="hidden" name="redirect_to" value="<?= e($_SERVER['REQUEST_URI']); ?>">
                                <button type="submit">Remove</button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/templates/footer.php'; ?>
