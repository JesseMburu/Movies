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
