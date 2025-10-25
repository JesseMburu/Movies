<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/media.php';
require_once __DIR__ . '/includes/utils.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/admin.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$media = $id ? fetch_media_by_id($id) : null;
$videoMime = 'video/mp4';
$audioMime = 'audio/mpeg';

if ($media) {
    $videoExt = strtolower(pathinfo($media['video_path'], PATHINFO_EXTENSION));
    $videoMime = match ($videoExt) {
        'webm' => 'video/webm',
        'ogg' => 'video/ogg',
        default => 'video/mp4',
    };

    if (!empty($media['audio_path'])) {
        $audioExt = strtolower(pathinfo($media['audio_path'], PATHINFO_EXTENSION));
        $audioMime = match ($audioExt) {
            'ogg' => 'audio/ogg',
            'wav' => 'audio/wav',
            default => 'audio/mpeg',
        };
    }
}

$current = current_user();
if ($media) {
    $device = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $quality = $_GET['quality'] ?? 'auto';
    record_watch_event($current['id'] ?? null, $media['id'], $device, $quality);
}

include __DIR__ . '/templates/header.php';
?>
<?php if (!$media): ?>
    <section class="hero">
        <div class="hero-content">
            <h1>Title not found</h1>
            <p>The film you are looking for is no longer available or has not been published yet.</p>
            <a class="button" href="<?= asset_url('index.php'); ?>">Browse catalogue</a>
        </div>
    </section>
<?php else: ?>
    <section class="watch-hero">
        <div class="watch-player">
            <video id="filmPlayer" controls poster="<?= e(media_public_path($media['cover_path'], 'assets/images/fallback-cover.svg')); ?>">
                <source src="<?= e(media_public_path($media['video_path'])); ?>" type="<?= e($videoMime); ?>">
                Your browser does not support HTML5 video playback.
            </video>
            <?php if (!empty($media['audio_path'])): ?>
                <audio id="audioPlayer" controls class="hidden">
                    <source src="<?= e(media_public_path($media['audio_path'])); ?>" type="<?= e($audioMime); ?>">
                    Your browser does not support HTML5 audio playback.
                </audio>
                <div class="toggle-group">
                    <button class="button" data-player="video">Visual edition</button>
                    <button class="button ghost" data-player="audio">Audio drama</button>
                </div>
            <?php endif; ?>
        </div>
        <div class="watch-details">
            <span class="badge"><?= $media['release_year'] ?: date('Y'); ?></span>
            <h1><?= e($media['title']); ?></h1>
            <p class="creator">By <?= e($media['creator_name']); ?></p>
            <p class="description"><?= e($media['description']); ?></p>
            <ul class="meta-list">
                <li><strong>Duration:</strong> <?= format_duration($media['duration_minutes']); ?></li>
                <li><strong>Published:</strong> <?= format_date($media['created_at']); ?></li>
                <li><strong>Genres:</strong> <?= $media['genres'] ? e(implode(', ', $media['genres'])) : 'Independent'; ?></li>
            </ul>
        </div>
    </section>
<?php endif; ?>
<?php include __DIR__ . '/templates/footer.php'; ?>
