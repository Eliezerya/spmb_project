-- Database: spmb_db
CREATE DATABASE IF NOT EXISTS spmb_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE spmb_db;

-- users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(200) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('user','admin','superadmin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- applicants (pendaftaran)
CREATE TABLE applicants (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  full_name VARCHAR(200) NOT NULL,
  birthdate DATE DEFAULT NULL,
  program VARCHAR(200) DEFAULT NULL,
  doc_ktp VARCHAR(255) DEFAULT NULL,
  doc_kk VARCHAR(255) DEFAULT NULL,
  doc_other VARCHAR(255) DEFAULT NULL,
  status ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- NOTE: Create a superadmin account after import.
-- Example: generate a password hash in PHP: echo password_hash('yourpassword', PASSWORD_DEFAULT);
-- Then run:
-- INSERT INTO users (name, email, password, role) VALUES ('Super Admin', 'super@spmb.local', '[HASH]', 'superadmin');
