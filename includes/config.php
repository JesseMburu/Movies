<?php
// Basic application configuration values.

define('DB_HOST', 'localhost');
define('DB_NAME', 'rae_streaming');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'ReelAudio Experience');
define('BASE_URL', '/RAE');
define('PROJECT_ROOT', realpath(__DIR__ . '/..'));

define('UPLOAD_VIDEO_DIR', __DIR__ . '/../uploads/videos/');
define('UPLOAD_AUDIO_DIR', __DIR__ . '/../uploads/audios/');
define('UPLOAD_COVER_DIR', __DIR__ . '/../uploads/covers/');
define('UPLOAD_PROFILE_DIR', __DIR__ . '/../uploads/profiles/');

define('ALLOWED_VIDEO_TYPES', ['video/mp4', 'video/webm', 'video/ogg']);
define('ALLOWED_AUDIO_TYPES', ['audio/mpeg', 'audio/mp3', 'audio/ogg']);
define('ALLOWED_COVER_TYPES', ['image/jpeg', 'image/png', 'image/webp']);

define('MAX_VIDEO_SIZE', 1024 * 1024 * 1024); // 1GB

define('SESSION_COOKIE_NAME', 'rae_session');

// Ensure upload directories exist at runtime.
$uploadDirs = [UPLOAD_VIDEO_DIR, UPLOAD_AUDIO_DIR, UPLOAD_COVER_DIR, UPLOAD_PROFILE_DIR];
foreach ($uploadDirs as $dir) {
    if (!is_dir($dir)) {
        mkdir($dir, 0775, true);
    }
}
