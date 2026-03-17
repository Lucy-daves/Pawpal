-- ================================================
--  PawPal Database Setup
--  Run this in phpMyAdmin > SQL tab
-- ================================================

CREATE DATABASE IF NOT EXISTS pawpal_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE pawpal_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  fname      VARCHAR(100) NOT NULL,
  lname      VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  phone      VARCHAR(30),
  password   VARCHAR(255) NOT NULL,
  pet_pref   VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Adoption Applications Table
CREATE TABLE IF NOT EXISTS adoptions (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  fname       VARCHAR(100) NOT NULL,
  lname       VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  phone       VARCHAR(30)  NOT NULL,
  address     TEXT         NOT NULL,
  age         INT,
  job         VARCHAR(150),
  home_type   VARCHAR(100),
  own_rent    VARCHAR(50),
  other_pets  VARCHAR(100),
  kids        VARCHAR(100),
  pet_choice  VARCHAR(150) NOT NULL,
  experience  VARCHAR(100),
  reason      TEXT         NOT NULL,
  notes       TEXT,
  status      ENUM('pending','approved','rejected') DEFAULT 'pending',
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Service Bookings Table
CREATE TABLE IF NOT EXISTS bookings (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  owner_name   VARCHAR(150) NOT NULL,
  owner_phone  VARCHAR(30)  NOT NULL,
  pet_name     VARCHAR(100) NOT NULL,
  service_type VARCHAR(100) NOT NULL,
  pet_type     VARCHAR(50),
  book_date    DATE         NOT NULL,
  book_time    VARCHAR(20)  NOT NULL,
  status       ENUM('pending','confirmed','completed','cancelled') DEFAULT 'pending',
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample Users (password: demo1234)
INSERT INTO users (fname, lname, email, phone, password, pet_pref) VALUES
('Demo', 'User', 'demo@pawpal.com', '+63 912 000 0000',
 '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'dog');

-- ================================================
--  Done! Your PawPal database is ready.
-- ================================================
