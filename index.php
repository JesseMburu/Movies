<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/media.php';
require_once __DIR__ . '/includes/utils.php';
include __DIR__ . '/templates/header.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$mediaItems = $q !== '' ? search_media($q) : fetch_recent_media();
?>
<section class="hero">
    <div class="hero-content">
        <h1>Cinema-grade stories. Anywhere.</h1>
        <p>Host and stream premium short films with a platform tailored for filmmakers and fans. Watch stunning visuals or switch to immersive audio when you are on the move.</p>
        <form class="search-form" method="get" action="">
            <input type="text" name="q" placeholder="Search by title, creator, or feel" value="<?= e($q); ?>" />
            <button type="submit">Search</button>
        </form>
    </div>
    <div class="hero-art">
        <div class="hero-card">Dolby-grade playback</div>
        <div class="hero-card">Creator royalties</div>
        <div class="hero-card">Stream on every device</div>
    </div>
</section>
<section class="media-grid">
    <div class="section-heading">
        <h2><?= $q ? 'Results for "' . e($q) . '"' : 'Premieres this week'; ?></h2>
        <a class="view-all" href="<?= asset_url('audio-app.php'); ?>">Audio collection →</a>
    </div>
    <?php if (empty($mediaItems)): ?>
        <p class="empty-state">No titles found yet. Be the first to upload a story that matches Netflix-level standards.</p>
    <?php else: ?>
        <div class="card-grid">
            <?php foreach ($mediaItems as $media): ?>
                <article class="media-card">
                    <a href="<?= asset_url('watch.php?id=' . $media['id']); ?>">
                        <div class="media-card__cover" style="background-image: url('<?= e(media_public_path($media['cover_path'], 'assets/images/fallback-cover.svg')); ?>');"></div>
                        <div class="media-card__body">
                            <h3><?= e($media['title']); ?></h3>
                            <p><?= e($media['description']); ?></p>
                            <div class="meta">
                                <span><?= e($media['creator_name']); ?></span>
                                <span><?= format_date($media['created_at']); ?></span>
                            </div>
                        </div>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/templates/footer.php'; ?>
