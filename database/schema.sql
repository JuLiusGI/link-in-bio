-- ============================================
-- Link-in-Bio Database Schema
-- Version: 1.0
-- MySQL 8.0+
-- ============================================

-- Create database
CREATE DATABASE IF NOT EXISTS link_in_bio 
CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE link_in_bio;

-- ============================================
-- USERS TABLE
-- Stores authentication credentials
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(255) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Constraints
    CONSTRAINT uq_users_username UNIQUE (username),
    CONSTRAINT uq_users_email UNIQUE (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- PROFILES TABLE
-- Stores public profile information
-- One-to-One relationship with users
-- ============================================
CREATE TABLE IF NOT EXISTS profiles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    bio TEXT DEFAULT NULL,
    profile_pic VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint
    CONSTRAINT fk_profiles_user_id 
        FOREIGN KEY (user_id) 
        REFERENCES users(id) 
        ON DELETE CASCADE,
    
    -- Ensure one profile per user
    CONSTRAINT uq_profiles_user_id UNIQUE (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- LINKS TABLE
-- Stores social/web links for each profile
-- One-to-Many relationship with profiles
-- ============================================
CREATE TABLE IF NOT EXISTS links (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    profile_id INT UNSIGNED NOT NULL,
    label VARCHAR(100) NOT NULL,
    url VARCHAR(2048) NOT NULL,
    sort_order INT UNSIGNED DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Foreign key constraint
    CONSTRAINT fk_links_profile_id 
        FOREIGN KEY (profile_id) 
        REFERENCES profiles(id) 
        ON DELETE CASCADE,
    
    -- Index for efficient ordering queries
    INDEX idx_links_profile_sort (profile_id, sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- SEED DATA (Optional - for testing)
-- Remove or modify for production
-- ============================================

-- Create a default admin user
-- Password: "password123" (CHANGE THIS IN PRODUCTION!)
-- Generated with: password_hash('password123', PASSWORD_DEFAULT)
INSERT INTO users (username, email, password_hash) VALUES 
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Create profile for admin
INSERT INTO profiles (user_id, full_name, bio) VALUES 
(1, 'John Doe', 'Developer & Content Creator. Building cool things on the web.');

-- Add sample links
INSERT INTO links (profile_id, label, url, sort_order) VALUES 
(1, 'GitHub', 'https://github.com/johndoe', 1),
(1, 'LinkedIn', 'https://linkedin.com/in/johndoe', 2),
(1, 'Twitter', 'https://twitter.com/johndoe', 3),
(1, 'Portfolio', 'https://johndoe.dev', 4);

-- ============================================
-- USEFUL QUERIES
-- ============================================

-- Get profile with links by username
-- SELECT p.*, u.username, 
--        (SELECT JSON_ARRAYAGG(JSON_OBJECT('id', l.id, 'label', l.label, 'url', l.url))
--         FROM links l WHERE l.profile_id = p.id AND l.is_active = 1 ORDER BY l.sort_order) as links
-- FROM profiles p
-- JOIN users u ON u.id = p.user_id
-- WHERE u.username = 'admin';
