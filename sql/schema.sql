CREATE DATABASE IF NOT EXISTS credmanager_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE credmanager_db;

CREATE TABLE users (
  user_id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  google_id VARCHAR(255) NULL UNIQUE,
  password VARCHAR(255) NULL,
  account_type ENUM('personal','business') NOT NULL DEFAULT 'personal',
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  theme ENUM('light','dark') NOT NULL DEFAULT 'dark',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE businesses (
  business_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  business_name VARCHAR(150) NOT NULL,
  business_email VARCHAR(150) NULL,
  phone VARCHAR(20) NULL,
  address TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE contacts (
  contact_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  business_id INT NULL,
  name VARCHAR(100) NOT NULL,
  contact_type ENUM('individual','customer','supplier','other') NOT NULL DEFAULT 'individual',
  phone VARCHAR(20) NULL,
  email VARCHAR(150) NULL,
  address TEXT NULL,
  notes TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (business_id) REFERENCES businesses(business_id) ON DELETE CASCADE,
  INDEX (user_id, business_id)
) ENGINE=InnoDB;

CREATE TABLE debts (
  debt_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  business_id INT NULL,
  contact_id INT NOT NULL,
  debt_type ENUM('lent','borrowed') NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  description VARCHAR(255) NOT NULL,
  reference_no VARCHAR(100) NULL,
  loan_date DATE NOT NULL,
  due_date DATE NULL,
  status ENUM('active','completed') NOT NULL DEFAULT 'active',
  share_token CHAR(32) NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (business_id) REFERENCES businesses(business_id) ON DELETE CASCADE,
  FOREIGN KEY (contact_id) REFERENCES contacts(contact_id) ON DELETE RESTRICT,
  CHECK (amount > 0),
  INDEX (user_id, status, due_date)
) ENGINE=InnoDB;

-- Repayments are never edited or deleted: a mistake is "reversed" (audit trail).
CREATE TABLE repayments (
  repayment_id INT AUTO_INCREMENT PRIMARY KEY,
  debt_id INT NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  repayment_date DATE NOT NULL,
  payment_method ENUM('Cash','bKash','Nagad','Bank','Other') NOT NULL DEFAULT 'Cash',
  notes TEXT NULL,
  status ENUM('valid','reversed') NOT NULL DEFAULT 'valid',
  reversed_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (debt_id) REFERENCES debts(debt_id) ON DELETE CASCADE,
  CHECK (amount > 0)
) ENGINE=InnoDB;

CREATE TABLE notifications (
  notification_id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  debt_id INT NULL,
  title VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  notification_type ENUM('upcoming','overdue','payment') NOT NULL,
  is_read BOOLEAN NOT NULL DEFAULT FALSE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
  FOREIGN KEY (debt_id) REFERENCES debts(debt_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL,
  ip_address VARCHAR(45) NOT NULL,
  attempted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (email, attempted_at)
) ENGINE=InnoDB;

CREATE TABLE ai_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX (user_id, created_at),
  FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB;