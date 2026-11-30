-- Mama Njeri Kitchen reservation database (import through phpMyAdmin)
CREATE DATABASE IF NOT EXISTS mama_njeri_kitchen CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mama_njeri_kitchen;
CREATE TABLE IF NOT EXISTS reservations (
    reservation_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    guests TINYINT UNSIGNED NOT NULL,
    special_requests VARCHAR(500) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_reservation_date (reservation_date)
) ENGINE=InnoDB;
