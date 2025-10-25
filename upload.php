<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/media.php';
require_once __DIR__ . '/includes/utils.php';

require_admin();

$genres = fetch_all_genres();
$errors = [];
$success = '';

function store_uploaded_file(string $key, string $destinationDir, array $allowedTypes): ?string
{
    if (!isset($_FILES[$key]) || $_FILES[$key]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$key];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Failed uploading file: ' . $file['name']);
    }

    if (!in_array($file['type'], $allowedTypes, true)) {
        throw new RuntimeException('Invalid file type for ' . $file['name']);
    }

    if ($key === 'video' && $file['size'] > MAX_VIDEO_SIZE) {
        throw new RuntimeException('Video file exceeds the 1GB limit.');
    }

    if (!is_dir($destinationDir)) {
        mkdir($destinationDir, 0775, true);
    }

    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $filename = bin2hex(random_bytes(8)) . '.' . $extension;
    $targetPath = rtrim($destinationDir, '/\\') . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
        throw new RuntimeException('Unable to store file ' . $file['name']);
    }

    $normalized = str_replace('\\', '/', $targetPath);
    $root = str_replace('\\', '/', PROJECT_ROOT);
    if (strpos($normalized, $root) === 0) {
        $normalized = ltrim(substr($normalized, strlen($root)), '/');
    }
    return $normalized;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $releaseYear = (int) ($_POST['release_year'] ?? date('Y'));
    $duration = (int) ($_POST['duration'] ?? 0);
    $genreIds = $_POST['genres'] ?? [];

    if ($title === '') {
        $errors[] = 'Give the film a title.';
    }

    if (!isset($_FILES['video']) || $_FILES['video']['error'] === UPLOAD_ERR_NO_FILE) {
        $errors[] = 'Please upload a mastered video file (MP4/WebM).';
    }

    if (empty($errors)) {
        try {
            $videoPath = store_uploaded_file('video', UPLOAD_VIDEO_DIR, ALLOWED_VIDEO_TYPES);
            if (!$videoPath) {
                throw new RuntimeException('Video upload missing.');
            }
            $audioPath = null;
            if (isset($_FILES['audio']) && $_FILES['audio']['error'] !== UPLOAD_ERR_NO_FILE) {
                $audioPath = store_uploaded_file('audio', UPLOAD_AUDIO_DIR, ALLOWED_AUDIO_TYPES);
            }
            $coverPath = null;
            if (isset($_FILES['cover']) && $_FILES['cover']['error'] !== UPLOAD_ERR_NO_FILE) {
                $coverPath = store_uploaded_file('cover', UPLOAD_COVER_DIR, ALLOWED_COVER_TYPES);
            }

            $pdo = getPDO();
            $stmt = $pdo->prepare('INSERT INTO media (user_id, title, description, video_path, audio_path, cover_path, release_year, duration_minutes) VALUES (:user_id, :title, :description, :video_path, :audio_path, :cover_path, :release_year, :duration)');
            $stmt->execute([
                'user_id' => current_user()['id'],
                'title' => $title,
                'description' => $description,
                'video_path' => $videoPath,
                'audio_path' => $audioPath,
                'cover_path' => $coverPath,
                'release_year' => $releaseYear,
                'duration' => $duration,
            ]);

            $mediaId = (int) $pdo->lastInsertId();
            assign_genres($mediaId, array_map('intval', $genreIds));

            $success = 'Film uploaded successfully! It is now live for streaming.';
        } catch (Throwable $e) {
            $errors[] = $e->getMessage();
        }
    }
}

include __DIR__ . '/templates/header.php';
?>
<section class="upload-section">
    <div class="upload-card">
        <h1>Upload a cinema-ready title</h1>
        <p class="helper">Deliver premium masters that meet Netflix-style encoding and metadata standards.</p>

        <?php if ($success): ?>
            <div class="alert success"><?= e($success); ?></div>
        <?php endif; ?>

        <?php if ($errors): ?>
            <div class="alert danger">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form class="upload-form" method="post" enctype="multipart/form-data" data-confirm="Publish this title to the catalogue?">
            <div class="form-grid">
                <label>Title
                    <input type="text" name="title" value="<?= e($_POST['title'] ?? ''); ?>" required />
                </label>
                <label>Release year
                    <input type="number" name="release_year" value="<?= e($_POST['release_year'] ?? date('Y')); ?>" min="1900" max="<?= date('Y'); ?>" />
                </label>
                <label>Duration (minutes)
                    <input type="number" name="duration" value="<?= e($_POST['duration'] ?? ''); ?>" min="1" max="600" />
                </label>
            </div>

            <label>Synopsis
                <textarea name="description" rows="4" placeholder="Tell the audience why this story matters."><?= e($_POST['description'] ?? ''); ?></textarea>
            </label>

            <label>Genres</label>
            <div class="genre-grid">
                <?php foreach ($genres as $genre): ?>
                    <label class="genre-chip">
                        <input type="checkbox" name="genres[]" value="<?= (int) $genre['id']; ?>" <?= in_array((string) $genre['id'], $_POST['genres'] ?? [], true) ? 'checked' : ''; ?> />
                        <span><?= e($genre['name']); ?></span>
                    </label>
                <?php endforeach; ?>
            </div>

            <label>Video master (MP4/WebM)
                <input type="file" name="video" accept=".mp4,.webm,.ogg" required />
            </label>

            <label>Optional audio track (MP3/OGG)
                <input type="file" name="audio" accept=".mp3,.mpeg,.ogg" />
            </label>

            <label>Cover artwork (JPG/PNG/WebP)
                <input type="file" name="cover" accept=".jpg,.jpeg,.png,.webp" />
            </label>

            <button type="submit" class="button full">Publish title</button>
        </form>
    </div>
</section>
<?php include __DIR__ . '/templates/footer.php'; ?>
