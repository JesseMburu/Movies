<?php
require_once __DIR__ . '/db.php';

function fetch_recent_media(int $limit = 12): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT m.*, u.name as creator_name FROM media m JOIN users u ON u.id = m.user_id ORDER BY m.created_at DESC LIMIT :limit');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

function fetch_media_by_id(int $id): ?array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT m.*, u.name as creator_name FROM media m JOIN users u ON u.id = m.user_id WHERE m.id = :id');
    $stmt->execute(['id' => $id]);
    $media = $stmt->fetch();
    if (!$media) {
        return null;
    }

    $genreStmt = $pdo->prepare('SELECT g.name FROM genres g INNER JOIN media_genres mg ON mg.genre_id = g.id WHERE mg.media_id = :id ORDER BY g.name');
    $genreStmt->execute(['id' => $id]);
    $media['genres'] = array_column($genreStmt->fetchAll(), 'name');
    return $media;
}

function search_media(string $query): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT m.*, u.name as creator_name FROM media m JOIN users u ON u.id = m.user_id WHERE m.title LIKE :title OR m.description LIKE :description ORDER BY m.created_at DESC');
    $like = '%' . $query . '%';
    $stmt->execute([
        'title' => $like,
        'description' => $like,
    ]);
    return $stmt->fetchAll();
}

function fetch_media_for_user(int $userId): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM media WHERE user_id = :user ORDER BY created_at DESC');
    $stmt->execute(['user' => $userId]);
    return $stmt->fetchAll();
}

function fetch_all_genres(): array
{
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT * FROM genres ORDER BY name');
    return $stmt->fetchAll();
}

function assign_genres(int $mediaId, array $genreIds): void
{
    if (empty($genreIds)) {
        return;
    }
    $pdo = getPDO();
    $pdo->prepare('DELETE FROM media_genres WHERE media_id = :id')->execute(['id' => $mediaId]);

    $stmt = $pdo->prepare('INSERT INTO media_genres (media_id, genre_id) VALUES (:media_id, :genre_id)');
    foreach ($genreIds as $genreId) {
        if (!$genreId) {
            continue;
        }
        $stmt->execute([
            'media_id' => $mediaId,
            'genre_id' => $genreId,
        ]);
    }
}

function fetch_audio_playlist(): array
{
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT id, title, description, audio_path, cover_path, created_at FROM media WHERE audio_path IS NOT NULL ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function fetch_featured_media(): ?array
{
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT m.*, u.name as creator_name
        FROM media m
        JOIN users u ON u.id = m.user_id
        WHERE m.cover_path IS NOT NULL
        ORDER BY m.created_at DESC
        LIMIT 1');
    $media = $stmt->fetch();
    if (!$media) {
        return null;
    }

    $genreStmt = $pdo->prepare('SELECT g.name FROM genres g INNER JOIN media_genres mg ON mg.genre_id = g.id WHERE mg.media_id = :id ORDER BY g.name');
    $genreStmt->execute(['id' => $media['id']]);
    $media['genres'] = array_column($genreStmt->fetchAll(), 'name');

    return $media;
}

function fetch_latest_media_cards(int $limit = 6): array
{
    return fetch_recent_media($limit);
}

function fetch_genre_highlights(int $limit = 8): array
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM genres ORDER BY name LIMIT :limit');
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $genres = $stmt->fetchAll();

    if (!$genres) {
        return [];
    }

    $mediaStmt = $pdo->prepare('SELECT m.*, u.name as creator_name
        FROM media m
        JOIN media_genres mg ON mg.media_id = m.id
        JOIN users u ON u.id = m.user_id
        WHERE mg.genre_id = :genre
        ORDER BY m.created_at DESC
        LIMIT 1');

    $highlights = [];
    foreach ($genres as $genre) {
        $mediaStmt->execute(['genre' => $genre['id']]);
        $media = $mediaStmt->fetch();
        $highlights[] = [
            'genre' => $genre['name'],
            'media' => $media ?: null,
        ];
    }

    return $highlights;
}
