CREATE DATABASE IF NOT EXISTS bmms_db;
USE bmms_db;

-- Categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO categories (name) VALUES ('Electrical'), ('Plumbing'), ('Cleaning'), ('Painting');

-- Users
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NULL,
    phone VARCHAR(20) NULL,
    username VARCHAR(50) UNIQUE NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('super_admin', 'admin', 'worker', 'resident') NOT NULL,
    worker_category_id INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (worker_category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- OTPs
CREATE TABLE otps (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    otp_code VARCHAR(10) NOT NULL,
    expires_at DATETIME NOT NULL,
    is_verified TINYINT(1) DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Maintenance Requests
CREATE TABLE maintenance_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    resident_id INT NOT NULL,
    category_id INT NOT NULL,
    problem_details TEXT NOT NULL,
    location VARCHAR(255) NULL,
    image_path VARCHAR(255) NULL,
    status ENUM('pending', 'assigned', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (resident_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Assignments
CREATE TABLE assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    request_id INT NOT NULL,
    worker_id INT NOT NULL,
    status ENUM('assigned', 'completed') DEFAULT 'assigned',
    completion_image_path VARCHAR(255) NULL,
    assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    FOREIGN KEY (request_id) REFERENCES maintenance_requests(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Expenses
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    assignment_id INT NOT NULL,
    worker_id INT NOT NULL,
    expense_details TEXT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    receipt_image_path VARCHAR(255) NULL,
    status ENUM('pending', 'admin_approved', 'super_admin_approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (assignment_id) REFERENCES assignments(id) ON DELETE CASCADE,
    FOREIGN KEY (worker_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Initial default users
-- password is 'password'
INSERT INTO users (name, email, password, role) VALUES 
('Super Admin', 'superadmin@gmail.com', '$2y$10$x7D8Eg81cLKa802j5NCTUecS.vhj1Q8cD/yyrjZ0NNgz3IwDbRP8q', 'super_admin'),
('Admin', 'admin@gmail.com', '$2y$10$x7D8Eg81cLKa802j5NCTUecS.vhj1Q8cD/yyrjZ0NNgz3IwDbRP8q', 'admin');
