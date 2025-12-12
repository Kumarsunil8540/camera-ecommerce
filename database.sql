-- Create Database
CREATE DATABASE wedding_management;
USE wedding_management;

CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE,
    password VARCHAR(255),
    role ENUM('admin','camera_man') DEFAULT 'camera_man',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE events (
    event_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    event_name VARCHAR(150) NOT NULL,
    client_name VARCHAR(120) NOT NULL,
    client_phone VARCHAR(15),
    address TEXT,
    event_date DATE,
    qr_code VARCHAR(255),         -- future use (QR link stored)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id)
);

CREATE TABLE photos (
    photo_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT NOT NULL,
    photo_url VARCHAR(255) NOT NULL,   -- where the image is stored
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id) ON DELETE CASCADE
);

CREATE TABLE download_logs (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    event_id INT,
    photo_id INT,
    ip_address VARCHAR(50),
    downloaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (event_id) REFERENCES events(event_id),
    FOREIGN KEY (photo_id) REFERENCES photos(photo_id)
);
CREATE TABLE gallery (
    gallery_id INT AUTO_INCREMENT PRIMARY KEY,

    event_id INT NULL,              -- agar event se li gayi hai
    photo_id INT NULL,              -- original photo ka id (photos table se)
    
    photo_url VARCHAR(255) NOT NULL,  -- dono me same column
    
    description TEXT NULL,          -- only manual uploads ke liye
    
    source_type ENUM('event_photo','manual') NOT NULL,
    
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (event_id) REFERENCES events(event_id),
    FOREIGN KEY (photo_id) REFERENCES photos(photo_id)
);
