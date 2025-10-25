# ReelAudio Experience (RAE)

ReelAudio Experience is a premium streaming portal for curated short films. Creators can upload video masters (plus optional high fidelity audio editions) while viewers can watch in the browser or switch to an audio-only experience.

## Features
- Secure creator accounts with registration and login flows.
- Upload workflow that accepts video masters, optional stereo audio tracks, and cover artwork with genre tagging.
- Netflix-inspired discovery page with featured grid and search.
- Dedicated watch page that toggles between video and audio editions.
- Audio app experience with a curated playlist-style interface.
- Creator dashboard summarising catalogue stats.
- Profile management with editable details and creator avatar upload.
- Administrator console with security tooling, playback history, and CDN/engine insights.

## Stack
- PHP 8+ (tested with PDO + MySQL)
- MySQL / MariaDB
- HTML5, CSS3, Vanilla JavaScript

## Getting Started
1. Import the schema provided in `database.sql`:
   ```sql
   SOURCE /path/to/database.sql;
   ```
2. Update the database credentials in `includes/config.php` if they differ from your local setup.
3. Place the project in your server root (e.g., `c:/xampp/htdocs/RAE`) and ensure the `uploads/` directories are writable by the web server.
4. (Optional but recommended) Seed an administrator account by running `php admin/create_admin.php` from the project root. Update the email/password inside the script beforehand if needed.
5. Navigate to `http://localhost/RAE/index.php` to explore the catalogue.

## Uploading Titles
- Create an account via the “Join” button, sign in, and head to the Upload page.
- Provide a high-level synopsis, duration, release year, genres, and your mastered video (`.mp4`, `.webm`, `.ogg`).
- Optionally include an audio-only edition (`.mp3`, `.ogg`) and a poster image (`.jpg`, `.png`, `.webp`).
- Uploaded files are stored under `uploads/videos`, `uploads/audios`, and `uploads/covers`.

## Directory Overview
```
assets/            Static stylesheets, scripts, and fallback imagery.
includes/          Configuration, database access, auth helpers, media queries.
templates/         Header and footer partials shared across pages.
uploads/           Storage directories for uploaded media (ensure writable).
  ├── videos/
  ├── audios/
  ├── covers/
  └── profiles/
```

## Notes
- Maximum video upload size is set to ~1GB by default; adjust `MAX_VIDEO_SIZE` in `includes/config.php` if necessary.
- The schema pre-populates a handful of genres. Extend `genres` to match your catalogue needs.
- Existing databases should add the avatar column with `ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL AFTER password_hash;`.
- Existing databases should also create the watch history table (see `database.sql`) to enable the admin activity feed.
- No cron jobs or background processing are required; all streaming uses native HTML5 players.

## Admin Access
- Default admin credentials (after running the seeder) are `admin@rae.local` / `Admin@123!`. Update or disable the seeder script after first run.
- Only accounts with the `admin` role can reach `admin/dashboard.php`. Regular profile users will be redirected if they attempt to access the console.
- Administrators can review platform security metrics, watch history, and hashed user credentials directly from the dashboard.
