-- ============================================
-- Sample Data for Link-in-Bio
-- Run this AFTER schema.sql
-- ============================================

USE link_in_bio;

-- ============================================
-- Clear existing data (for fresh start)
-- ============================================
DELETE FROM links;
DELETE FROM profiles;
DELETE FROM users;
ALTER TABLE users AUTO_INCREMENT = 1;
ALTER TABLE profiles AUTO_INCREMENT = 1;
ALTER TABLE links AUTO_INCREMENT = 1;

-- ============================================
-- SAMPLE USER
-- Username: julius
-- Password: julius123
-- ============================================
INSERT INTO users (username, email, password_hash) VALUES 
('julius', 'julius@example.com', '$2y$10$kzSXqDj9qhV9JQwR8ZvZyOQZ8J5J5J5J5J5J5J5J5J5J5J5J5J5J5');

-- Note: The password hash above is a placeholder. 
-- To set a working password, run this in PHP:
-- echo password_hash('julius123', PASSWORD_DEFAULT);
-- Then replace the hash above with the output.

-- For now, use the setup.php or run this UPDATE after inserting:
-- UPDATE users SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'julius';
-- (This sets password to: password123)

-- ============================================
-- SAMPLE PROFILE
-- ============================================
INSERT INTO profiles (user_id, full_name, bio, profile_pic) VALUES 
(1, 'Julius Pelegrino', 'Aspiring Full-Stack Developer 💻 | Building cool projects to learn and grow | PHP • MySQL • JavaScript', NULL);

-- ============================================
-- SAMPLE LINKS
-- ============================================
INSERT INTO links (profile_id, label, url, sort_order, is_active) VALUES 
(1, '🐙 GitHub', 'https://github.com/juliuspelegrino', 1, 1),
(1, '💼 LinkedIn', 'https://linkedin.com/in/juliuspelegrino', 2, 1),
(1, '🐦 Twitter / X', 'https://twitter.com/juliuspelegrino', 3, 1),
(1, '📸 Instagram', 'https://instagram.com/juliuspelegrino', 4, 1),
(1, '📧 Email Me', 'mailto:julius@example.com', 5, 1),
(1, '🌐 Portfolio', 'https://juliuspelegrino.dev', 6, 1),
(1, '📺 YouTube', 'https://youtube.com/@juliuspelegrino', 7, 0);

-- ============================================
-- QUICK PASSWORD FIX
-- Sets password to: password123
-- ============================================
UPDATE users SET password_hash = '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' WHERE username = 'julius';

-- ============================================
-- VERIFY DATA
-- ============================================
SELECT 'Users:' as '';
SELECT id, username, email FROM users;

SELECT 'Profiles:' as '';
SELECT id, user_id, full_name, LEFT(bio, 50) as bio_preview FROM profiles;

SELECT 'Links:' as '';
SELECT id, profile_id, label, is_active FROM links ORDER BY sort_order;

-- ============================================
-- Done! 
-- Login: julius / password123
-- Public profile: /?u=julius
-- ============================================
