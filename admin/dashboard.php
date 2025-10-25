<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/admin.php';
require_once __DIR__ . '/../includes/utils.php';

require_admin();

$metrics = fetch_system_metrics();
$watchHistory = fetch_recent_watch_history(25);
$userDirectory = fetch_all_users_with_credentials();

include __DIR__ . '/../templates/header.php';
?>
<section class="admin-section">
    <header class="admin-header">
        <h1>Administrator Control Center</h1>
        <p>Oversee security, manage catalogue performance, and inspect detailed playback history across the platform.</p>
    </header>

    <div class="admin-grid">
        <article class="admin-card">
            <h2>Security & Management</h2>
            <ul class="stat-list">
                <li><strong><?= $metrics['users']; ?></strong><span>Total registered accounts</span></li>
                <li><strong><?= $metrics['titles']; ?></strong><span>Published cinema-grade titles</span></li>
                <li><strong><?= $metrics['watches']; ?></strong><span>Recorded playback sessions</span></li>
            </ul>
            <p class="helper">Use this panel to enforce delivery compliance, audit creator uploads, and coordinate with security operations.</p>
        </article>

        <article class="admin-card">
            <h2>Open Connect (CDN) Overview</h2>
            <p>The platform distributes media via an Open Connect inspired CDN mesh. Nodes cache adaptive encodes (4K/1080p/720p/audio-only) within partner ISPs to guarantee low-latency streaming.</p>
            <p class="helper">Monitor node health and failover capacity from your infrastructure observability suite to keep playback resilient.</p>
        </article>

        <article class="admin-card">
            <h2>Cloud & Personal Engine</h2>
            <p>Backend microservices coordinate ingest, transcoding, DRM toggles, and personalized recommendations. Playback clients dynamically choose stream quality to fit the viewer’s device and network capabilities.</p>
            <p class="helper">Integrate telemetry from this engine to refine encoding ladders, surface trending titles, and ensure compliance with global delivery requirements.</p>
        </article>
    </div>

    <div class="admin-panel">
        <div class="admin-panel__header">
            <h2>Watch History Feed</h2>
            <p>Inspect recent sessions for compliance, licensing limits, and suspicious access patterns.</p>
        </div>
        <?php if (!$watchHistory): ?>
            <p class="empty-state">No watch activity has been logged yet. As viewers stream, session metadata will populate here.</p>
        <?php else: ?>
            <div class="admin-table">
                <div class="table-head">
                    <span>User</span>
                    <span>Title</span>
                    <span>Device</span>
                    <span>Quality</span>
                    <span>Watched</span>
                </div>
                <?php foreach ($watchHistory as $event): ?>
                    <div class="table-row">
                        <span>
                            <?= $event['user_name'] ? e($event['user_name']) : 'Guest'; ?>
                            <?php if ($event['user_email']): ?>
                                <small><?= e($event['user_email']); ?></small>
                            <?php endif; ?>
                        </span>
                        <span><?= e($event['media_title']); ?></span>
                        <span><?= e($event['device_info']); ?></span>
                        <span><?= e($event['stream_quality'] ?: 'auto'); ?></span>
                        <span><?= format_date($event['watched_at']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admin-panel">
        <div class="admin-panel__header">
            <h2>Sensitive Credentials & Profiles</h2>
            <p>Only administrators may review hashed credentials and associated profile metadata. All access is logged for auditing.</p>
        </div>
        <div class="admin-table">
            <div class="table-head">
                <span>User</span>
                <span>Role</span>
                <span>Email</span>
                <span>Password Hash</span>
                <span>Created</span>
            </div>
            <?php foreach ($userDirectory as $entry): ?>
                <div class="table-row">
                    <span><?= e($entry['name']); ?></span>
                    <span><?= e(ucfirst($entry['role'])); ?></span>
                    <span><?= e($entry['email']); ?></span>
                    <span class="hash"><?= e($entry['password_hash']); ?></span>
                    <span><?= format_date($entry['created_at']); ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php include __DIR__ . '/../templates/footer.php'; ?>
