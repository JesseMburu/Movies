CREATE DATABASE IF NOT EXISTS rae_streaming CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rae_streaming;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    profile_image VARCHAR(255) DEFAULT NULL,
    role ENUM('creator', 'admin') NOT NULL DEFAULT 'creator',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    video_path VARCHAR(255) NOT NULL,
    audio_path VARCHAR(255),
    cover_path VARCHAR(255),
    release_year INT,
    duration_minutes INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_media_users FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS watch_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    media_id INT NOT NULL,
    device_info VARCHAR(255) NULL,
    stream_quality VARCHAR(50) NULL,
    watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_history_media FOREIGN KEY (media_id) REFERENCES media(id) ON DELETE CASCADE,
    CONSTRAINT fk_history_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_history_media (media_id),
    INDEX idx_history_user (user_id)
);

CREATE TABLE IF NOT EXISTS genres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE IF NOT EXISTS media_genres (
    media_id INT NOT NULL,
    genre_id INT NOT NULL,
    PRIMARY KEY (media_id, genre_id),
    CONSTRAINT fk_media_genres_media FOREIGN KEY (media_id) REFERENCES media(id) ON DELETE CASCADE,
    CONSTRAINT fk_media_genres_genres FOREIGN KEY (genre_id) REFERENCES genres(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS favorites (
    user_id INT NOT NULL,
    media_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, media_id),
    CONSTRAINT fk_favorites_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_favorites_media FOREIGN KEY (media_id) REFERENCES media(id) ON DELETE CASCADE
);

INSERT INTO genres (name) VALUES
    ('Drama'),
    ('Sci-Fi'),
    ('Documentary'),
    ('Thriller'),
    ('Animation'),
    ('Romance'),
    ('Action'),
    ('Fantasy'),
    ('Experimental')
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- For existing installations, add the new profile image column with:
-- ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL AFTER password_hash;
-- To track viewing activity on existing databases, run:
-- CREATE TABLE watch_history (
--     id INT AUTO_INCREMENT PRIMARY KEY,
--     user_id INT NULL,
--     media_id INT NOT NULL,
--     device_info VARCHAR(255) NULL,
--     stream_quality VARCHAR(50) NULL,
--     watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
--     CONSTRAINT fk_history_media FOREIGN KEY (media_id) REFERENCES media(id) ON DELETE CASCADE,
--     CONSTRAINT fk_history_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
--     INDEX idx_history_media (media_id),
--     INDEX idx_history_user (user_id)
-- );
