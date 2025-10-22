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
