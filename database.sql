CREATE DATABASE IF NOT EXISTS memory_card_game CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE memory_card_game;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(30) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    difficulty ENUM('easy','medium','hard') NOT NULL,
    score INT NOT NULL DEFAULT 0,
    moves INT NOT NULL DEFAULT 0,
    duration_seconds INT NOT NULL DEFAULT 0,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_scores_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_leaderboard (difficulty, score, duration_seconds)
);
