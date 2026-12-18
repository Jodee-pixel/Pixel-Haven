-- Import this file in phpMyAdmin. It creates a fresh database and sample catalogue.
-- If MySQL 8 reports sql_require_primary_key=ON and you have permission,
-- run this once in the same session before importing:
-- SET SESSION sql_require_primary_key = 0;
CREATE DATABASE IF NOT EXISTS pixel_haven CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pixel_haven;
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL,
  description VARCHAR(500) NOT NULL,
  price DECIMAL(10,2) UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id)
) ENGINE=InnoDB;
CREATE TABLE IF NOT EXISTS messages (
  id INT UNSIGNED AUTO_INCREMENT,
  user_id INT UNSIGNED NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT fk_message_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;
-- Fictional products, priced in Eastern Caribbean dollars. Import sample data once.
INSERT IGNORE INTO products (id,name,category,description,price,stock) VALUES
(1,'NovaBook Pro 14','Laptops','A lightweight laptop for school, work and creative projects.',2499.00,8),
(2,'Pixel Core Desktop','Computers','A performance desktop for productivity and gaming.',3299.00,4),
(3,'Orbit X Smartphone','Phones','A sleek smartphone with a bright display and fast performance.',1299.00,12),
(4,'Glitch RGB Keyboard','Gaming','Mechanical keys and customizable lighting.',249.00,15),
(5,'Echo Wireless Headset','Audio','Wireless over-ear headphones for music and gaming.',189.00,10),
(6,'Pulse Wireless Mouse','Accessories','An ergonomic wireless mouse with adjustable sensitivity.',85.00,20);

-- Contact-message fallback account. Password is for demonstration only.
INSERT IGNORE INTO users (id,name,email,password_hash,role) VALUES
(1,'Demo customer','demo@pixelhaven.local','$2y$10$KwKiJSpNgVajOvkYPE2qC.vkv9dXFI0EMct2Zhc2eh2ci.hS.ghv2','customer');
