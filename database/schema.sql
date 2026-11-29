CREATE DATABASE IF NOT EXISTS perknest CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE perknest;

CREATE TABLE IF NOT EXISTS customers (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  mobile VARCHAR(20) NOT NULL UNIQUE,
  email VARCHAR(190) NULL,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS code_batches (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  batch_name VARCHAR(100) NOT NULL,
  points_value INT UNSIGNED NOT NULL,
  quantity INT UNSIGNED NOT NULL,
  created_by VARCHAR(190) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS product_codes (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  batch_id BIGINT UNSIGNED NOT NULL,
  code_hash CHAR(64) NOT NULL UNIQUE,
  status ENUM('unused','redeemed','disabled') NOT NULL DEFAULT 'unused',
  redeemed_by BIGINT UNSIGNED NULL,
  redeemed_at TIMESTAMP NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_code_batch FOREIGN KEY (batch_id) REFERENCES code_batches(id),
  CONSTRAINT fk_code_customer FOREIGN KEY (redeemed_by) REFERENCES customers(id),
  INDEX idx_code_status (status)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS points_ledger (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  points_delta INT NOT NULL,
  entry_type ENUM('earn','redeem','adjustment') NOT NULL,
  reference_id BIGINT UNSIGNED NULL,
  note VARCHAR(255) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ledger_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
  INDEX idx_ledger_customer (customer_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rewards (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description VARCHAR(255) NOT NULL DEFAULT '',
  points_cost INT UNSIGNED NOT NULL,
  stock INT UNSIGNED NOT NULL DEFAULT 0,
  active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reward_redemptions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  customer_id BIGINT UNSIGNED NOT NULL,
  reward_id BIGINT UNSIGNED NOT NULL,
  points_spent INT UNSIGNED NOT NULL,
  status ENUM('requested','approved','fulfilled','cancelled') NOT NULL DEFAULT 'requested',
  redemption_ref VARCHAR(32) NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_redemption_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
  CONSTRAINT fk_redemption_reward FOREIGN KEY (reward_id) REFERENCES rewards(id),
  INDEX idx_redemption_status (status, created_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS security_attempts (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ip_hash CHAR(64) NOT NULL,
  attempted_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_attempt_ip_time (ip_hash, attempted_at)
) ENGINE=InnoDB;

INSERT INTO rewards (title, description, points_cost, stock, active)
SELECT '₹100 Product Voucher', 'A voucher for your next eligible purchase.', 100, 100, 1
WHERE NOT EXISTS (SELECT 1 FROM rewards WHERE title='₹100 Product Voucher');
INSERT INTO rewards (title, description, points_cost, stock, active)
SELECT 'Factory Merchandise Kit', 'A branded merchandise gift set.', 250, 30, 1
WHERE NOT EXISTS (SELECT 1 FROM rewards WHERE title='Factory Merchandise Kit');
INSERT INTO rewards (title, description, points_cost, stock, active)
SELECT 'Premium Gift Box', 'A special gift box from the factory.', 500, 10, 1
WHERE NOT EXISTS (SELECT 1 FROM rewards WHERE title='Premium Gift Box');
