CREATE DATABASE IF NOT EXISTS civic_management
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE civic_management;

SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS feedback;
DROP TABLE IF EXISTS complaint_updates;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS complaints;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS departments;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  mobile VARCHAR(15) NOT NULL UNIQUE,
  email VARCHAR(120) NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('citizen','admin','officer') NOT NULL DEFAULT 'citizen',
  department_id INT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE departments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_name VARCHAR(100) NOT NULL,
  department_id INT NOT NULL,
  default_deadline_hours INT NOT NULL DEFAULT 72,
  FOREIGN KEY (department_id) REFERENCES departments(id)
) ENGINE=InnoDB;

CREATE TABLE complaints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  complaint_code VARCHAR(30) NOT NULL UNIQUE,
  citizen_id INT NOT NULL,
  category_id INT NOT NULL,
  department_id INT NOT NULL,
  officer_id INT NULL,
  title VARCHAR(200) NOT NULL,
  description TEXT NOT NULL,
  location VARCHAR(255) NOT NULL,
  area VARCHAR(100) NOT NULL,
  image VARCHAR(255) NULL,
  resolution_image VARCHAR(255) NULL,
  status ENUM('Pending','Assigned','In Progress','Pending Verification','Resolved','Reopened','Rejected') NOT NULL DEFAULT 'Pending',
  deadline DATETIME NULL,
  is_escalated TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (citizen_id) REFERENCES users(id),
  FOREIGN KEY (category_id) REFERENCES categories(id),
  FOREIGN KEY (department_id) REFERENCES departments(id),
  FOREIGN KEY (officer_id) REFERENCES users(id),
  INDEX idx_status(status),
  INDEX idx_area_category(area, category_id),
  INDEX idx_deadline(deadline)
) ENGINE=InnoDB;

CREATE TABLE complaint_updates (
  id INT AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL,
  updated_by INT NOT NULL,
  status VARCHAR(50) NOT NULL,
  remarks TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
  FOREIGN KEY (updated_by) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE feedback (
  id INT AUTO_INCREMENT PRIMARY KEY,
  complaint_id INT NOT NULL UNIQUE,
  citizen_id INT NOT NULL,
  rating TINYINT NOT NULL,
  comments TEXT NULL,
  verification_status ENUM('Confirmed','Reopened') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE CASCADE,
  FOREIGN KEY (citizen_id) REFERENCES users(id),
  CHECK (rating BETWEEN 1 AND 5)
) ENGINE=InnoDB;

CREATE TABLE notifications (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  complaint_id INT NULL,
  message TEXT NOT NULL,
  is_read TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (complaint_id) REFERENCES complaints(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO departments(department_name, description) VALUES
('Road Maintenance','Road repairs, potholes and damaged public roads'),
('Sanitation','Garbage collection and public cleanliness'),
('Water Supply','Water leakage and water supply issues'),
('Electricity','Streetlights and public electrical issues'),
('Drainage','Drainage and sewage management');

INSERT INTO categories(category_name, department_id, default_deadline_hours) VALUES
('Potholes',1,72),
('Damaged Roads',1,96),
('Garbage Collection',2,24),
('Overflowing Dustbins',2,24),
('Water Leakage',3,48),
('Streetlight Failure',4,48),
('Blocked Drainage',5,48);
