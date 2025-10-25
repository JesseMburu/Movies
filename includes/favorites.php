<?php

require_once __DIR__ . '/db.php';

function add_to_favorites(int $userId, int $mediaId): void
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('INSERT INTO favorites (user_id, media_id) VALUES (:user, :media)
        ON DUPLICATE KEY UPDATE created_at = VALUES(created_at)');
    $stmt->execute([
        'user' => $userId,
        'media' => $mediaId,
    ]);
}

function remove_from_favorites(int $userId, int $mediaId): void
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('DELETE FROM favorites WHERE user_id = :user AND media_id = :media');
    $stmt->execute([
        'user' => $userId,
        'media' => $mediaId,
    ]);
}

function fetch_user_favorites(int $userId): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT m.*, u.name as creator_name
        FROM favorites f
        JOIN media m ON m.id = f.media_id
        JOIN users u ON u.id = m.user_id
        WHERE f.user_id = :user
        ORDER BY f.created_at DESC');
    $stmt->execute(['user' => $userId]);
    return $stmt->fetchAll();
}

function fetch_user_favorite_ids(int $userId): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT media_id FROM favorites WHERE user_id = :user');
    $stmt->execute(['user' => $userId]);
    return array_map('intval', array_column($stmt->fetchAll(), 'media_id'));
}

function is_favorite_media(int $userId, int $mediaId): bool
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT 1 FROM favorites WHERE user_id = :user AND media_id = :media LIMIT 1');
    $stmt->execute([
        'user' => $userId,
        'media' => $mediaId,
    ]);
    return (bool) $stmt->fetchColumn();
}
