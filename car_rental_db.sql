-- Car Rental System migration script
-- Import this into phpMyAdmin to update an existing database without deleting data.

CREATE DATABASE IF NOT EXISTS `car rental db`;
USE `car rental db`;

CREATE TABLE IF NOT EXISTS `cars` (
  `car_id` INT NOT NULL AUTO_INCREMENT,
  `car_name` VARCHAR(100) NOT NULL,
  `model` VARCHAR(50) NOT NULL,
  `registration_no` VARCHAR(50) NOT NULL,
  `rental_price` DECIMAL(10,2) NOT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Available',
  `image_path` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`car_id`),
  UNIQUE KEY `uk_cars_registration_no` (`registration_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `customers` (
  `customer_id` INT NOT NULL AUTO_INCREMENT,
  `full_name` VARCHAR(120) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `email` VARCHAR(120) DEFAULT NULL,
  `address` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`customer_id`),
  UNIQUE KEY `uk_customers_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `bookings` (
  `booking_id` INT NOT NULL AUTO_INCREMENT,
  `customer_id` INT NOT NULL,
  `car_id` INT NOT NULL,
  `booking_date` DATE NOT NULL,
  `return_date` DATE DEFAULT NULL,
  `total_price` DECIMAL(10,2) DEFAULT NULL,
  `status` VARCHAR(20) NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`booking_id`),
  KEY `idx_bookings_customer_id` (`customer_id`),
  KEY `idx_bookings_car_id` (`car_id`),
  CONSTRAINT `fk_bookings_customers`
    FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT `fk_bookings_cars`
    FOREIGN KEY (`car_id`) REFERENCES `cars` (`car_id`)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'user') NOT NULL DEFAULT 'user',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE `cars`
  ADD COLUMN IF NOT EXISTS `image_path` VARCHAR(255) DEFAULT NULL AFTER `status`;

ALTER TABLE `cars`
  AUTO_INCREMENT = 7;

INSERT IGNORE INTO `users` (`username`, `password`, `role`) VALUES
('admin', SHA2('admin123', 256), 'admin'),
('user', SHA2('user123', 256), 'user');

-- This script does not delete existing rows.
-- It only creates missing tables/columns and seeds default login accounts if they are absent.
