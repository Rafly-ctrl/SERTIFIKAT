CREATE DATABASE IF NOT EXISTS custom_sertifikat;
USE custom_sertifikat;

-- Users table with Role
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Projects table (Stores the "Canvas" state)
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(100) DEFAULT 'Untitled Certificate',
    template_style VARCHAR(50) DEFAULT 'classic',
    theme_color VARCHAR(20) DEFAULT '#daa520',
    design_data JSON, -- Stores positions, text content, etc.
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Deprecated/Legacy table (Optional: keep for Admin generic data)
CREATE TABLE IF NOT EXISTS participants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    institution VARCHAR(100) NOT NULL,
    role VARCHAR(50) NOT NULL,
    template_style VARCHAR(50) DEFAULT 'classic',
    theme_color VARCHAR(20) DEFAULT '#daa520',
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin (Pass: admin123)
INSERT INTO users (full_name, username, password, role) 
VALUES ('Administrator', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE role='admin';
