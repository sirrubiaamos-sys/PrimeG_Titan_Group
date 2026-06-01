-- Primeg Titan Group database schema
-- Database: primeg_titan_group

CREATE DATABASE IF NOT EXISTS primeg_titan_group CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE primeg_titan_group;

-- =====================
-- Admin users
-- =====================
CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Users
-- =====================
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  phone VARCHAR(30) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,

  email_verified TINYINT(1) NOT NULL DEFAULT 0,
  email_verification_token VARCHAR(64) DEFAULT NULL,
  email_verification_expires_at DATETIME DEFAULT NULL,

  remember_token_selector VARCHAR(64) DEFAULT NULL,
  remember_token_validator_hash VARCHAR(64) DEFAULT NULL,

  is_active TINYINT(1) NOT NULL DEFAULT 1,
  last_login_at DATETIME DEFAULT NULL,

  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL
);

-- =====================
-- Services
-- =====================
CREATE TABLE IF NOT EXISTS services (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT NOT NULL,
  icon_class VARCHAR(120) NOT NULL DEFAULT 'fa-solid fa-wand-magic-sparkles',
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Testimonials
-- =====================
CREATE TABLE IF NOT EXISTS testimonials (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  role VARCHAR(120) DEFAULT NULL,
  rating DECIMAL(2,1) NOT NULL DEFAULT 5.0,
  quote TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Blog
-- =====================
CREATE TABLE IF NOT EXISTS blog_posts (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(180) NOT NULL,
  slug VARCHAR(200) NOT NULL UNIQUE,
  category VARCHAR(80) NOT NULL DEFAULT 'General',
  excerpt TEXT DEFAULT NULL,
  content LONGTEXT NOT NULL,

  featured_image VARCHAR(255) DEFAULT NULL,
  featured_video_url VARCHAR(255) DEFAULT NULL,

  is_published TINYINT(1) NOT NULL DEFAULT 1,
  created_by INT UNSIGNED DEFAULT NULL,

  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NULL DEFAULT NULL,

  INDEX idx_blog_category (category),
  INDEX idx_blog_created_at (created_at)
);

-- =====================
-- Contact submissions
-- =====================
CREATE TABLE IF NOT EXISTS contact (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  subject VARCHAR(160) DEFAULT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- Password reset tokens
-- =====================
CREATE TABLE IF NOT EXISTS password_resets (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  selector VARCHAR(64) NOT NULL UNIQUE,
  validator_hash VARCHAR(64) NOT NULL,
  requested_at DATETIME NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME DEFAULT NULL,

  CONSTRAINT fk_password_resets_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
);

-- =====================
-- Newsletters (optional)
-- =====================
CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- =====================
-- User activity
-- =====================
CREATE TABLE IF NOT EXISTS user_activities (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  action VARCHAR(120) NOT NULL,
  meta JSON DEFAULT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_user_activities_user
    FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE
);

-- =====================
-- Sample data
-- =====================
-- NOTE: Replace admin password hash after install.
INSERT INTO admin_users (full_name, email, password_hash, is_active) VALUES
('Admin Primeg', 'admin@primegtitandemo.com', '$2y$10$replace_with_admin_password_hash', 1)
ON DUPLICATE KEY UPDATE full_name=VALUES(full_name);

INSERT INTO services (title, description, icon_class, sort_order) VALUES
('Digital Marketing', 'Boost brand visibility and drive measurable growth through modern marketing strategies.', 'fa-solid fa-bullhorn', 10),
('Graphic Design', 'Professional, modern visuals for brands—logos, posters, banners, and social media creatives.', 'fa-solid fa-pen-nib', 20),
('Website Development', 'Fast, secure, responsive websites built with modern technologies and clean UI/UX.', 'fa-solid fa-code', 30),
('Pest Control Agency Referral', 'Connect with trusted pest control providers for fast and effective solutions.', 'fa-solid fa-shield-virus', 40),
('Tech & Electronic Sales', 'Quality electronic products with reliable support.', 'fa-solid fa-microchip', 50),
('Social Media Management', 'Content planning, posting, and engagement to grow your audience consistently.', 'fa-solid fa-chart-line', 60),
('Business Promotion', 'Campaigns that attract customers and help your business stand out.', 'fa-solid fa-bullseye', 70),
('Training and Consultancy', 'Practical training and expert consulting for teams and individuals.', 'fa-solid fa-chalkboard-user', 80)
ON DUPLICATE KEY UPDATE title=VALUES(title);

INSERT INTO testimonials (name, role, rating, quote) VALUES
('Amina S.', 'Business Owner', 5.0, 'Primeg Titan Group delivered exactly what we needed—our online presence improved immediately.'),
('Chinedu O.', 'Marketing Manager', 4.8, 'Professional team, great communication, and strong results. Highly recommended.'),
('Grace M.', 'Startup Founder', 4.9, 'The website and marketing campaign were top-notch. We got more leads in weeks.')
;

INSERT INTO blog_posts (title, slug, category, excerpt, content, featured_image, featured_video_url, is_published, created_at) VALUES
('How to Choose the Right Digital Marketing Strategy', 'digital-marketing-strategy', 'Digital Marketing', 'A practical guide to selecting strategies that match your goals.', 'Digital marketing strategy content goes here.', 'blog1.jpg', NULL, 1, NOW()),
('Modern Graphic Design Tips for Brand Consistency', 'graphic-design-consistency', 'Graphic Design', 'Keep your brand cohesive across all platforms.', 'Graphic design content goes here.', 'blog2.jpg', NULL, 1, NOW()),
('Website Development Checklist for Fast Performance', 'website-performance-checklist', 'Website Development', 'Improve speed, security, and user experience.', 'Website performance checklist content goes here.', NULL, NULL, 1, NOW())
ON DUPLICATE KEY UPDATE title=VALUES(title);

