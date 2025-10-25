<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/media.php';
require_once __DIR__ . '/includes/favorites.php';
require_once __DIR__ . '/includes/utils.php';

ensure_session();
$currentUser = current_user();
$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$mediaItems = $q !== '' ? search_media($q) : fetch_recent_media();
$heroCovers = pick_movie_covers();
$pageBackdrop = $heroCovers[0]['image'] ?? asset_url('assets/images/fallback-cover.svg');
$featuredMedia = fetch_featured_media() ?? ($mediaItems[0] ?? null);
$latestMedia = fetch_latest_media_cards(6);
$genreHighlights = fetch_genre_highlights(8);
$favoriteIds = $currentUser ? fetch_user_favorite_ids((int) $currentUser['id']) : [];

include __DIR__ . '/templates/header.php';
?>

<section class="cinema-hero">
    <div class="cinema-hero__media" style="background-image: url('<?= e($featuredMedia ? media_public_path($featuredMedia['cover_path'], 'assets/images/fallback-cover.svg') : asset_url('assets/images/fallback-cover.svg')); ?>');">
        <div class="cinema-hero__overlay"></div>
    </div>
    <div class="cinema-hero__content">
        <div class="meta-badges">
            <?php if (!empty($featuredMedia['genres'])): ?>
                <?php foreach (array_slice($featuredMedia['genres'], 0, 4) as $genre): ?>
                    <span class="pill"><?= e($genre); ?></span>
                <?php endforeach; ?>
            <?php else: ?>
                <span class="pill">New drop</span>
            <?php endif; ?>
        </div>
        <h1><?= e($featuredMedia['title'] ?? 'Featured Spotlight'); ?></h1>
        <p><?= e($featuredMedia['description'] ?? 'Stream auteur-grade cinema with neon-soaked lighting powered by your custom palette.'); ?></p>
        <div class="hero-meta">
            <?php if (!empty($featuredMedia['release_year'])): ?>
                <span><?= e($featuredMedia['release_year']); ?></span>
            <?php endif; ?>
            <?php if (!empty($featuredMedia['duration_minutes'])): ?>
                <span><?= format_duration((int) $featuredMedia['duration_minutes']); ?></span>
            <?php endif; ?>
        </div>
        <div class="hero-actions">
            <?php if ($featuredMedia): ?>
                <a class="button" href="<?= asset_url('watch.php?id=' . $featuredMedia['id']); ?>">Watch now</a>
                <?php if ($currentUser): ?>
                    <?php $heroFav = in_array((int) $featuredMedia['id'], $favoriteIds, true); ?>
                    <form class="favorite-toggle <?= $heroFav ? 'active' : ''; ?>" method="post" action="<?= asset_url('favorites.php'); ?>">
                        <input type="hidden" name="media_id" value="<?= (int) $featuredMedia['id']; ?>">
                        <input type="hidden" name="intent" value="<?= $heroFav ? 'remove' : 'add'; ?>">
                        <input type="hidden" name="redirect_to" value="<?= e($_SERVER['REQUEST_URI']); ?>">
                        <button type="submit"><?= $heroFav ? 'Remove from list' : 'Add to list'; ?></button>
                    </form>
                <?php else: ?>
                    <a class="favorite-toggle ghost" href="<?= asset_url('login.php'); ?>">Log in to save</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="media-grid" id="latest">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Latest update</p>
            <h2><?= $q ? 'Results for "' . e($q) . '"' : 'Fresh drops this week'; ?></h2>
        </div>
        <a class="view-all" href="<?= asset_url('audio-app.php'); ?>">See all</a>
    </div>
    <?php if (empty($latestMedia)): ?>
        <p class="empty-state">No titles found yet. Be the first to upload a story that matches Netflix-level standards.</p>
    <?php else: ?>
        <div class="media-scroll">
            <?php foreach ($latestMedia as $media): ?>
                <?php $isFav = $currentUser ? in_array((int) $media['id'], $favoriteIds, true) : false; ?>
                <article class="media-card media-card--tall">
                    <div class="media-card__cover" style="background-image: url('<?= e(media_public_path($media['cover_path'], 'assets/images/fallback-cover.svg')); ?>');"></div>
                    <div class="media-card__body">
                        <p class="genre-pill"><?= e(format_date($media['created_at'])); ?></p>
                        <h3><?= e($media['title']); ?></h3>
                        <p><?= e($media['description']); ?></p>
                        <div class="meta">
                            <span><?= e($media['creator_name']); ?></span>
                        </div>
                    </div>
                    <div class="card-actions">
                        <a class="button ghost" href="<?= asset_url('watch.php?id=' . $media['id']); ?>">Watch</a>
                        <?php if ($currentUser): ?>
                            <form class="favorite-toggle <?= $isFav ? 'active' : ''; ?>" method="post" action="<?= asset_url('favorites.php'); ?>">
                                <input type="hidden" name="media_id" value="<?= (int) $media['id']; ?>">
                                <input type="hidden" name="intent" value="<?= $isFav ? 'remove' : 'add'; ?>">
                                <input type="hidden" name="redirect_to" value="<?= e($_SERVER['REQUEST_URI']); ?>">
                                <button type="submit"><?= $isFav ? 'Saved' : 'Add'; ?></button>
                            </form>
                        <?php else: ?>
                            <a class="favorite-toggle ghost" href="<?= asset_url('login.php'); ?>">Save</a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<section class="genre-showcase">
    <div class="section-heading">
        <div>
            <p class="eyebrow">Genres</p>
            <h2>Pick a mood</h2>
        </div>
    </div>
    <div class="genre-showcase-grid">
        <?php foreach ($genreHighlights as $highlight): ?>
            <?php $media = $highlight['media']; ?>
            <article class="genre-card">
                <div class="genre-card__cover" style="background-image: url('<?= e($media ? media_public_path($media['cover_path'], 'assets/images/fallback-cover.svg') : asset_url('assets/images/fallback-cover.svg')); ?>');"></div>
                <div class="genre-card__body">
                    <div>
                        <p class="eyebrow"><?= e($highlight['genre']); ?></p>
                        <h3><?= e($media['title'] ?? 'Upload in this genre'); ?></h3>
                    </div>
                    <div class="card-actions">
                        <?php if ($media): ?>
                            <a class="button ghost" href="<?= asset_url('watch.php?id=' . $media['id']); ?>">Play</a>
                            <?php if ($currentUser): ?>
                                <?php $isFav = in_array((int) $media['id'], $favoriteIds, true); ?>
                                <form class="favorite-toggle <?= $isFav ? 'active' : ''; ?>" method="post" action="<?= asset_url('favorites.php'); ?>">
                                    <input type="hidden" name="media_id" value="<?= (int) $media['id']; ?>">
                                    <input type="hidden" name="intent" value="<?= $isFav ? 'remove' : 'add'; ?>">
                                    <input type="hidden" name="redirect_to" value="<?= e($_SERVER['REQUEST_URI']); ?>">
                                    <button type="submit"><?= $isFav ? 'Saved' : 'Add'; ?></button>
                                </form>
                            <?php else: ?>
                                <a class="favorite-toggle ghost" href="<?= asset_url('login.php'); ?>">Save</a>
                            <?php endif; ?>
                        <?php else: ?>
                            <p class="empty-state">Be first to create in this genre.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include __DIR__ . '/templates/footer.php'; ?>
