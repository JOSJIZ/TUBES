CREATE DATABASE IF NOT EXISTS `ruangkerja`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `ruangkerja`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `role` VARCHAR(20) NOT NULL,
  `is_active` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `work_orders` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_code` VARCHAR(24) NULL,
  `title` VARCHAR(180) NOT NULL,
  `client` VARCHAR(180) NOT NULL,
  `assignee` VARCHAR(100) NOT NULL,
  `deadline` DATE NOT NULL,
  `priority` VARCHAR(20) NOT NULL DEFAULT 'Normal',
  `status` VARCHAR(20) NOT NULL DEFAULT 'progress',
  `progress` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` DATETIME NULL,
  `updated_at` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `work_orders_order_code_unique` (`order_code`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;
