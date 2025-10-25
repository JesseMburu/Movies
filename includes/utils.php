<?php
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function asset_url(string $path): string
{
    $trimmed = ltrim($path, '/');
    return rtrim(BASE_URL, '/') . '/' . $trimmed;
}

function media_public_path(?string $path, string $default = ''): string
{
    if (!$path) {
        return $default;
    }
    $relative = str_replace(['\\', '//'], '/', $path);
    $relative = preg_replace('#^.+/uploads/#', 'uploads/', $relative);
    return asset_url($relative);
}

function format_duration(?int $minutes): string
{
    if (!$minutes) {
        return 'N/A';
    }
    $hours = intdiv($minutes, 60);
    $mins = $minutes % 60;
    if ($hours > 0) {
        return sprintf('%dh %02dm', $hours, $mins);
    }
    return sprintf('%d min', $mins);
}

function format_date(string $datetime): string
{
    return date('M d, Y', strtotime($datetime));
}

/**
 * Curated gallery of cinematic cover art for hero mosaics.
 */
function movie_cover_gallery(): array
{
    $covers = [
        [
            'title' => 'Neon Pulse',
            'tagline' => 'Cyber-noir pursuits through rain-soaked city blocks.',
            'image' => 'https://images.unsplash.com/photo-1502139214982-d0ad755818d8?auto=format&fit=crop&w=1200&q=80',
        ],
        [
            'title' => 'Sahara Echoes',
            'tagline' => 'Ancestral legends collide with futuristic rebels.',
            'image' => 'https://images.unsplash.com/photo-1465310477141-6fb93167a273?auto=format&fit=crop&w=1200&q=80',
        ],
        [
            'title' => 'Orbital Drift',
            'tagline' => 'Two pilots rewrite the rules above a burning Earth.',
            'image' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1200&q=80',
        ],
        [
            'title' => 'After Midnight',
            'tagline' => 'Jazz clubs, crime lords, and red lights on film grain.',
            'image' => 'https://images.unsplash.com/photo-1469474968028-56623f02e42e?auto=format&fit=crop&w=1200&q=80',
        ],
        [
            'title' => 'Frontier Bloom',
            'tagline' => 'A rebel botanist turns wastelands into neon jungles.',
            'image' => 'https://images.unsplash.com/photo-1517602302552-471fe67acf66?auto=format&fit=crop&w=1200&q=80',
        ],
    ];

    return array_map(function ($cover) {
        if (empty($cover['image'])) {
            $cover['image'] = asset_url('assets/images/fallback-cover.svg');
        }
        return $cover;
    }, $covers);
}

function pick_movie_covers(int $count = 3): array
{
    $gallery = movie_cover_gallery();
    if ($count >= count($gallery)) {
        return $gallery;
    }
    shuffle($gallery);
    return array_slice($gallery, 0, max(1, $count));
}
