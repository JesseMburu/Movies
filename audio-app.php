<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/media.php';
require_once __DIR__ . '/includes/utils.php';

$playlist = fetch_audio_playlist();

include __DIR__ . '/templates/header.php';
?>
<section class="audio-app">
    <div class="audio-hero">
        <h1>Stream cinematic audio dramas</h1>
        <p>Switch to immersive soundtracks and commentaries crafted from the films in our catalogue.</p>
        <div class="audio-now-playing hidden" id="nowPlaying">
            <img id="nowCover" src="<?= asset_url('assets/images/fallback-cover.svg'); ?>" alt="Cover art">
            <div>
                <h2 id="nowTitle">Select a title</h2>
                <p id="nowDescription">Tap any audio edition to start listening.</p>
            </div>
        </div>
        <audio id="appAudio" controls preload="none">
            Your browser does not support HTML5 audio.
        </audio>
    </div>

    <?php if (!$playlist): ?>
        <p class="empty-state">No audio editions are live yet. Invite creators to upload high fidelity tracks.</p>
    <?php else: ?>
        <div class="audio-list">
            <?php foreach ($playlist as $item): ?>
                <article class="audio-card" data-audio="<?= e(media_public_path($item['audio_path'])); ?>" data-title="<?= e($item['title']); ?>" data-description="<?= e($item['description']); ?>" data-cover="<?= e(media_public_path($item['cover_path'], 'assets/images/fallback-cover.svg')); ?>">
                    <div class="cover" style="background-image: url('<?= e(media_public_path($item['cover_path'], 'assets/images/fallback-cover.svg')); ?>');"></div>
                    <div class="body">
                        <h3><?= e($item['title']); ?></h3>
                        <p><?= e($item['description']); ?></p>
                        <span class="meta">Published <?= format_date($item['created_at']); ?></span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/templates/footer.php'; ?>
