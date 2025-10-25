<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/media.php';

function fetch_system_metrics(): array
{
    $pdo = getPDO();
    $counts = $pdo->query("
        SELECT
            (SELECT COUNT(*) FROM users) AS total_users,
            (SELECT COUNT(*) FROM media) AS total_titles,
            (SELECT COUNT(*) FROM watch_history) AS total_watches
    ")->fetch();

    return [
        'users' => (int) ($counts['total_users'] ?? 0),
        'titles' => (int) ($counts['total_titles'] ?? 0),
        'watches' => (int) ($counts['total_watches'] ?? 0),
    ];
}

function fetch_recent_watch_history(int $limit = 20): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare("
        SELECT
            h.id,
            h.watched_at,
            h.device_info,
            h.stream_quality,
            u.name AS user_name,
            u.email AS user_email,
            m.title AS media_title
        FROM watch_history h
        LEFT JOIN users u ON u.id = h.user_id
        INNER JOIN media m ON m.id = h.media_id
        ORDER BY h.watched_at DESC
        LIMIT :limit
    ");
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function fetch_all_users_with_credentials(): array
{
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT id, name, email, role, profile_image, password_hash, created_at FROM users ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function record_watch_event(?int $userId, int $mediaId, ?string $deviceInfo = null, ?string $quality = null): void
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('INSERT INTO watch_history (user_id, media_id, device_info, stream_quality) VALUES (:user, :media, :device, :quality)');
    $stmt->execute([
        'user' => $userId,
        'media' => $mediaId,
        'device' => $deviceInfo,
        'quality' => $quality,
    ]);
}
