-- Trading Floor game database schema
-- Run once to set up the leaderboard tables

CREATE DATABASE IF NOT EXISTS trading_floor CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trading_floor;

CREATE TABLE IF NOT EXISTS scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(50) NOT NULL,
    score INT NOT NULL DEFAULT 0,
    level_reached INT NOT NULL DEFAULT 1,
    rank_title VARCHAR(30) NOT NULL DEFAULT 'Intern',
    portfolio_value INT NOT NULL DEFAULT 1000000,
    questions_correct INT NOT NULL DEFAULT 0,
    questions_total INT NOT NULL DEFAULT 0,
    max_streak INT NOT NULL DEFAULT 0,
    time_played INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_score (score DESC)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS daily_best (
    id INT AUTO_INCREMENT PRIMARY KEY,
    player_name VARCHAR(50) NOT NULL,
    score INT NOT NULL DEFAULT 0,
    play_date DATE NOT NULL,
    UNIQUE KEY unique_player_day (player_name, play_date),
    INDEX idx_date_score (play_date, score DESC)
) ENGINE=InnoDB;

-- Create the database user (update password before running)
-- CREATE USER IF NOT EXISTS 'trader'@'localhost' IDENTIFIED BY 'your_password';
-- GRANT ALL ON trading_floor.* TO 'trader'@'localhost';
-- FLUSH PRIVILEGES;
