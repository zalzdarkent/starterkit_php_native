-- --------------------------------------------------------
-- Database Starter Kit Schema
-- Database Name: starter_kit_db
-- --------------------------------------------------------

CREATE DATABASE IF NOT EXISTS `starter_kit_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `starter_kit_db`;

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `role` ENUM('admin', 'user'),
  `photo` VARCHAR(255),
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Default Users Seed Data
-- Passwords below are hashed using password_hash('admin123', PASSWORD_BCRYPT)
-- --------------------------------------------------------

INSERT INTO `users` (`id`, `username`, `email`, `password`, `name`, `role`, `photo`) VALUES
(1, 'admin', 'admin@example.com', '$2y$10$hmVLghcmgneuoR.LywlA8.LFdD1Wxk40SDip63STb1y77q9qno8KS', 'Administrator', 'admin', NULL),
(2, 'user', 'user@example.com', '$2y$10$RH0N7hLHfB6PNAiMessVf.YLObTmeaRY1GyKDD1FZG5H6sxQDKj7i', 'Sample User', 'user', NULL)
ON DUPLICATE KEY UPDATE `username`=`username`;
