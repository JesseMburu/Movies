<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/media.php';
require_once __DIR__ . '/includes/utils.php';

require_login();

$user = current_user();
$catalog = fetch_media_for_user($user['id']);
$totalTitles = count($catalog);
$withAudio = count(array_filter($catalog, fn ($item) => !empty($item['audio_path'])));

include __DIR__ . '/templates/header.php';
?>
<section class="dashboard">
    <div class="dashboard-header">
        <h1>Your creator studio</h1>
        <p>Manage the premium releases you have published on <?= e(APP_NAME); ?>.</p>
    </div>
    <div class="dashboard-stats">
        <div class="stat-card">
            <span class="label">Total titles</span>
            <span class="value"><?= $totalTitles; ?></span>
        </div>
        <div class="stat-card">
            <span class="label">Audio-ready</span>
            <span class="value"><?= $withAudio; ?></span>
        </div>
        <div class="stat-card">
            <span class="label">Last upload</span>
            <span class="value"><?= $totalTitles ? format_date($catalog[0]['created_at']) : '—'; ?></span>
        </div>
    </div>
    <div class="dashboard-actions">
        <a class="button" href="<?= asset_url('upload.php'); ?>">Upload new title</a>
    </div>

    <?php if (!$totalTitles): ?>
        <p class="empty-state">No releases yet. Upload your first short film and preview it instantly.</p>
    <?php else: ?>
        <div class="dashboard-table">
            <div class="table-header">
                <span>Title</span>
                <span>Year</span>
                <span>Duration</span>
                <span>Formats</span>
                <span>Published</span>
            </div>
            <?php foreach ($catalog as $media): ?>
                <div class="table-row">
                    <span><a href="<?= asset_url('watch.php?id=' . $media['id']); ?>"><?= e($media['title']); ?></a></span>
                    <span><?= e($media['release_year'] ?? '—'); ?></span>
                    <span><?= format_duration($media['duration_minutes'] ?? 0); ?></span>
                    <span><?= $media['audio_path'] ? 'Video + Audio' : 'Video'; ?></span>
                    <span><?= format_date($media['created_at']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
<?php include __DIR__ . '/templates/footer.php'; ?>
