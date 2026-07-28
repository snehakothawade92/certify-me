-- ============================================================================
-- Certify Me - Digital Certificate Issuance & Online Verification Portal
-- MySQL Database Schema & Initial Data Seeder (With Auth System)
-- ============================================================================

CREATE DATABASE IF NOT EXISTS `certify_me_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `certify_me_db`;

-- ----------------------------------------------------------------------------
-- Table Structure for `users` (Admin Authentication)
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL DEFAULT 'admin',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_uniq_username` (`username`),
  UNIQUE KEY `idx_uniq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Initial Admin Seeder: Username "admin" / Password "admin123"
INSERT INTO `users` (`username`, `email`, `password_hash`, `role`) VALUES
('admin', 'admin@certifyme.com', '$2y$10$wT0C15uT1.3m2xQ1x6mK4eY.V9FwZ4G4qY01zM00dG0Y4u9O.a60S', 'admin');

-- ----------------------------------------------------------------------------
-- Table Structure for `certificates`
-- ----------------------------------------------------------------------------
DROP TABLE IF EXISTS `certificates`;
CREATE TABLE `certificates` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `certificate_id` VARCHAR(32) NOT NULL,
  `recipient_name` VARCHAR(150) NOT NULL,
  `recipient_email` VARCHAR(150) DEFAULT NULL,
  `course_title` VARCHAR(255) NOT NULL,
  `issuer_name` VARCHAR(150) DEFAULT 'Certify Me EdTech Academy',
  `issue_date` DATE NOT NULL,
  `expiry_date` DATE DEFAULT NULL,
  `status` ENUM('active', 'revoked') NOT NULL DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_uniq_certificate_id` (`certificate_id`),
  INDEX `idx_recipient_name` (`recipient_name`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------------------
-- Sample Initial Data Seeder
-- ----------------------------------------------------------------------------
INSERT INTO `certificates` (`certificate_id`, `recipient_name`, `recipient_email`, `course_title`, `issuer_name`, `issue_date`, `expiry_date`, `status`) VALUES
('CRT-2026-89AF-3B12', 'Sarah Jenkins', 'sarah.jenkins@example.com', 'Advanced Web Application Development with CodeIgniter 4', 'Certify Me EdTech Academy', '2026-07-24', NULL, 'active'),
('CRT-2026-44B1-99D2', 'Marcus Vance', 'marcus.vance@example.com', 'Cloud Architecture & DevOps Deployment', 'Certify Me EdTech Academy', '2026-07-20', '2028-07-20', 'active'),
('CRT-2026-12EF-88C4', 'Elena Rostova', 'elena.rostova@example.com', 'Cybersecurity Foundations & Threat Analysis', 'Certify Me EdTech Academy', '2026-06-15', NULL, 'revoked');
