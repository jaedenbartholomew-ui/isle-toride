-- ============================================================
-- Isle Ride Taxi - MySQL schema + seed data
-- Import with:  mysql -u root -p < sql/schema.sql
-- (or paste into phpMyAdmin > Import)
-- ============================================================
CREATE DATABASE IF NOT EXISTS isle_ride CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE isle_ride;

-- Registered users. Passwords are stored ONLY as password_hash() hashes.
CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name     VARCHAR(100)  NOT NULL,
  email         VARCHAR(150)  NOT NULL UNIQUE,
  password_hash VARCHAR(255)  NOT NULL,
  role          ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at    TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Catalogue of rides / tours shown on the site and in the booking form.
CREATE TABLE IF NOT EXISTS rides (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(100) NOT NULL,
  category    ENUM('transfer','tour') NOT NULL,
  description VARCHAR(255) NOT NULL,
  duration    VARCHAR(40)  NOT NULL,
  price_usd   DECIMAL(8,2) NOT NULL,
  theme       TINYINT      NOT NULL DEFAULT 1   -- picks the card colour (1-4)
) ENGINE=InnoDB;

-- Bookings made by users  (full CRUD in bookings.php)
CREATE TABLE IF NOT EXISTS bookings (
  id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id         INT UNSIGNED NOT NULL,
  ride_id         INT UNSIGNED NOT NULL,
  pickup          VARCHAR(150) NOT NULL,
  dropoff         VARCHAR(150) NOT NULL,
  pickup_at       DATETIME     NOT NULL,
  passengers      TINYINT UNSIGNED NOT NULL DEFAULT 1,
  notes           VARCHAR(255) NULL,
  status          ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (ride_id) REFERENCES rides(id)
) ENGINE=InnoDB;

-- Messages from the contact form (read by the administrator in admin.php)
CREATE TABLE IF NOT EXISTS messages (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL,
  subject    VARCHAR(150) NOT NULL,
  body       TEXT         NOT NULL,
  is_read    TINYINT(1)   NOT NULL DEFAULT 0,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Newsletter sign-ups from the footer form
CREATE TABLE IF NOT EXISTS subscribers (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email      VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------- Seed data ----------------
INSERT INTO rides (name, category, description, duration, price_usd, theme) VALUES
('Airport Transfer',      'transfer', 'Meet-and-greet pick-up from the airport to any hotel on the island.', '45 min',  45.00, 1),
('Hotel to Hotel',        'transfer', 'Door-to-door private ride between resorts and guesthouses.',          '30 min',  30.00, 2),
('Town Run',              'transfer', 'Quick ride around the capital for shopping, markets and the harbour.', '20 min',  15.00, 3),
('Night Out Ride',        'transfer', 'Safe late-night pick-up from restaurants, bars and beach parties.',    '25 min',  25.00, 4),
('Island Highlights Tour','tour',     'Waterfalls, forts, a spice market and a chocolate factory in one day.', '8 hours', 120.00, 1),
('Half Day Beach Tour',   'tour',     'The best beaches on the south coast with time for a swim.',            '4 hours',  80.00, 2),
('Rainforest & Waterfalls','tour',    'Scenic drive and short guided walk to hidden falls.',                  '4 hours',  85.00, 3),
('Sunset Coast Tour',     'tour',     'Golden-hour drive along the coast with a rum-punch stop.',             '3 hours',  70.00, 4);

-- Demo administrator: admin@isleride.test / Admin123!   (CHANGE THIS before going live)
INSERT INTO users (full_name, email, password_hash, role) VALUES
('Site Admin', 'admin@isleride.test', '$2y$10$7e0cdEIOdJkNA/jEt2VEd.M4GZ0ok8ALE9VafvHx4hWo2Qxblh1Xe', 'admin');
