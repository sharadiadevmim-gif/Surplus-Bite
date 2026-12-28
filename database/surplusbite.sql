-- ========================================================
-- SurplusBite – Food Donation and Waste Management Platform
-- Complete MySQL Database Schema & Seed Data (Final Refined)
-- Compatible with XAMPP (phpMyAdmin), MySQL 8.0+, MariaDB 10.4+
-- ========================================================

CREATE DATABASE IF NOT EXISTS `surplusbite` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `surplusbite`;

SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- 1. Table: roles (Role-Based Access Control)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL COMMENT 'Display name: Administrator, Food Donor, NGO / Charity, Volunteer',
    `slug` VARCHAR(50) NOT NULL COMMENT 'Identifier: admin, donor, ngo, volunteer',
    `description` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `roles_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 2. Table: users (Authentication & User Management)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `role_id` BIGINT UNSIGNED NOT NULL,
    `name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(191) NOT NULL,
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `password` VARCHAR(255) NOT NULL,
    `phone` VARCHAR(30) NULL,
    `avatar` VARCHAR(255) NULL,
    `address` VARCHAR(255) NULL,
    `city` VARCHAR(100) NULL,
    `latitude` DECIMAL(10, 7) NULL COMMENT 'Default location for distance calculations',
    `longitude` DECIMAL(10, 7) NULL,
    `status` ENUM('active', 'suspended') NOT NULL DEFAULT 'active',
    `remember_token` VARCHAR(100) NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`),
    KEY `users_role_id_foreign` (`role_id`),
    KEY `users_status_index` (`status`),
    KEY `users_city_index` (`city`),
    CONSTRAINT `fk_users_role_id` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 3. Table: user_verifications (Donor & NGO Verification)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `user_verifications`;
CREATE TABLE `user_verifications` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NOT NULL,
    `organization_name` VARCHAR(200) NOT NULL COMMENT 'Registered business/restaurant/NGO name',
    `registration_number` VARCHAR(100) NOT NULL COMMENT 'Trade license / NGO registration ID / Tax ID',
    `document_type` VARCHAR(100) NOT NULL COMMENT 'Government ID, Trade License, NGO Certificate, Food Hygiene Certificate',
    `document_path` VARCHAR(255) NOT NULL COMMENT 'Path to uploaded proof document',
    `status` ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    `verified_by` BIGINT UNSIGNED NULL COMMENT 'Admin user ID who approved/rejected',
    `rejection_reason` TEXT NULL,
    `notes` TEXT NULL,
    `verified_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `user_verifications_user_id_unique` (`user_id`),
    KEY `user_verifications_verified_by_foreign` (`verified_by`),
    KEY `user_verifications_status_index` (`status`),
    CONSTRAINT `fk_verifications_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_verifications_verified_by` FOREIGN KEY (`verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. Table: food_categories (Food Classification)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `food_categories`;
CREATE TABLE `food_categories` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `slug` VARCHAR(100) NOT NULL,
    `description` VARCHAR(255) NULL,
    `icon` VARCHAR(100) NULL COMMENT 'Bootstrap icon class (e.g. bi-egg-fried)',
    `is_active` BOOLEAN NOT NULL DEFAULT TRUE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `food_categories_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Table: dietary_tags (Normalized Dietary Classifications)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `dietary_tags`;
CREATE TABLE `dietary_tags` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(50) NOT NULL,
    `slug` VARCHAR(50) NOT NULL,
    `description` VARCHAR(255) NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `dietary_tags_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Table: food_listings (Surplus Food Listings & Safety)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `food_listings`;
CREATE TABLE `food_listings` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `donor_id` BIGINT UNSIGNED NOT NULL COMMENT 'User ID of the donor',
    `category_id` BIGINT UNSIGNED NOT NULL,
    `title` VARCHAR(200) NOT NULL,
    `description` TEXT NOT NULL,
    `quantity` DECIMAL(10, 2) NOT NULL,
    `unit` VARCHAR(50) NOT NULL DEFAULT 'portions' COMMENT 'kg, portions, boxes, liters, packets',
    `estimated_servings` INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Estimated meals for Impact Tracker',
    `weight_kg` DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT 'Rescued food weight for Impact Tracker',
    
    -- Expiry & Schedule (Feature 4)
    `prepared_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'When cooked or prepared',
    `expiry_date` TIMESTAMP NOT NULL COMMENT 'Deadline before auto-expiration',
    `pickup_start_time` TIMESTAMP NOT NULL,
    `pickup_end_time` TIMESTAMP NOT NULL,
    
    -- Map-Based Discovery Location (Feature 5 & 6)
    `pickup_address` VARCHAR(255) NOT NULL,
    `city` VARCHAR(100) NOT NULL,
    `latitude` DECIMAL(10, 7) NOT NULL,
    `longitude` DECIMAL(10, 7) NOT NULL,
    `pickup_instructions` TEXT NULL,
    
    -- Food Safety Checklist (Feature 13)
    `storage_condition` ENUM('room_temperature', 'refrigerated', 'frozen', 'heated') NOT NULL DEFAULT 'room_temperature',
    `packaging_status` ENUM('sealed', 'boxed', 'wrapped', 'individual_containers') NOT NULL DEFAULT 'boxed',
    `safety_checklist_agreed` BOOLEAN NOT NULL DEFAULT FALSE,
    `safety_notes` TEXT NULL,
    
    -- Lifecycle Status (Feature 10)
    `status` ENUM('available', 'claimed', 'completed', 'expired', 'cancelled') NOT NULL DEFAULT 'available',
    
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL,
    
    PRIMARY KEY (`id`),
    KEY `food_listings_donor_id_foreign` (`donor_id`),
    KEY `food_listings_category_id_foreign` (`category_id`),
    KEY `food_listings_status_expiry_index` (`status`, `expiry_date`),
    KEY `food_listings_location_index` (`latitude`, `longitude`),
    KEY `food_listings_city_index` (`city`),
    CONSTRAINT `fk_listings_donor_id` FOREIGN KEY (`donor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_listings_category_id` FOREIGN KEY (`category_id`) REFERENCES `food_categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Table: food_listing_dietary_tag (Pivot for Indexed Dietary Search)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `food_listing_dietary_tag`;
CREATE TABLE `food_listing_dietary_tag` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `food_listing_id` BIGINT UNSIGNED NOT NULL,
    `dietary_tag_id` BIGINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `listing_dietary_tag_unique` (`food_listing_id`, `dietary_tag_id`),
    KEY `fk_dietary_tag_id` (`dietary_tag_id`),
    CONSTRAINT `fk_pivot_listing_id` FOREIGN KEY (`food_listing_id`) REFERENCES `food_listings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_pivot_tag_id` FOREIGN KEY (`dietary_tag_id`) REFERENCES `dietary_tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 8. Table: food_listing_images (Food Photos)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `food_listing_images`;
CREATE TABLE `food_listing_images` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `food_listing_id` BIGINT UNSIGNED NOT NULL,
    `image_path` VARCHAR(255) NOT NULL,
    `is_primary` BOOLEAN NOT NULL DEFAULT FALSE,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `food_listing_images_listing_id_foreign` (`food_listing_id`),
    CONSTRAINT `fk_listing_images_listing_id` FOREIGN KEY (`food_listing_id`) REFERENCES `food_listings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 9. Table: food_claims (Claim Requests & Approvals)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `food_claims`;
CREATE TABLE `food_claims` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `food_listing_id` BIGINT UNSIGNED NOT NULL,
    `ngo_id` BIGINT UNSIGNED NOT NULL COMMENT 'User ID of the claiming NGO',
    `status` ENUM('pending', 'accepted', 'rejected', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    `request_notes` TEXT NULL,
    `rejection_reason` TEXT NULL,
    `decision_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `food_claims_listing_ngo_unique` (`food_listing_id`, `ngo_id`),
    KEY `food_claims_ngo_id_foreign` (`ngo_id`),
    KEY `food_claims_status_index` (`status`),
    CONSTRAINT `fk_claims_listing_id` FOREIGN KEY (`food_listing_id`) REFERENCES `food_listings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_claims_ngo_id` FOREIGN KEY (`ngo_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 10. Table: deliveries (Volunteer Assignment & QR Handover)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `deliveries`;
CREATE TABLE `deliveries` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `food_claim_id` BIGINT UNSIGNED NOT NULL,
    `food_listing_id` BIGINT UNSIGNED NOT NULL,
    `volunteer_id` BIGINT UNSIGNED NULL COMMENT 'Assigned volunteer user ID',
    `assigned_by` BIGINT UNSIGNED NULL COMMENT 'NGO or Admin user ID who created the assignment',
    
    -- Status progression: unassigned -> assigned -> picked_up -> delivered
    `status` ENUM('unassigned', 'assigned', 'picked_up', 'delivered', 'failed') NOT NULL DEFAULT 'unassigned',
    
    -- Destinations
    `pickup_address` VARCHAR(255) NOT NULL,
    `dropoff_address` VARCHAR(255) NOT NULL,
    `dropoff_latitude` DECIMAL(10, 7) NULL,
    `dropoff_longitude` DECIMAL(10, 7) NULL,
    
    -- QR Code Verification Tokens (Feature 11)
    `pickup_qr_token` VARCHAR(64) NOT NULL UNIQUE COMMENT 'Unique token encoded in Donor pickup QR',
    `pickup_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `pickup_verified_by` BIGINT UNSIGNED NULL,
    
    `delivery_qr_token` VARCHAR(64) NOT NULL UNIQUE COMMENT 'Unique token encoded in NGO dropoff QR',
    `delivery_verified_at` TIMESTAMP NULL DEFAULT NULL,
    `delivery_verified_by` BIGINT UNSIGNED NULL,
    
    `proof_photo` VARCHAR(255) NULL COMMENT 'Photo taken during handover',
    `delivery_notes` TEXT NULL,
    
    -- Milestone Timestamps (Feature 10)
    `assigned_at` TIMESTAMP NULL DEFAULT NULL,
    `picked_up_at` TIMESTAMP NULL DEFAULT NULL,
    `delivered_at` TIMESTAMP NULL DEFAULT NULL,
    
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    PRIMARY KEY (`id`),
    UNIQUE KEY `deliveries_claim_id_unique` (`food_claim_id`),
    UNIQUE KEY `deliveries_listing_id_unique` (`food_listing_id`),
    KEY `deliveries_volunteer_id_foreign` (`volunteer_id`),
    KEY `deliveries_assigned_by_foreign` (`assigned_by`),
    KEY `deliveries_pickup_verified_by_foreign` (`pickup_verified_by`),
    KEY `deliveries_delivery_verified_by_foreign` (`delivery_verified_by`),
    KEY `deliveries_status_index` (`status`),
    
    CONSTRAINT `fk_deliveries_claim_id` FOREIGN KEY (`food_claim_id`) REFERENCES `food_claims` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_deliveries_listing_id` FOREIGN KEY (`food_listing_id`) REFERENCES `food_listings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_deliveries_volunteer_id` FOREIGN KEY (`volunteer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_deliveries_assigned_by` FOREIGN KEY (`assigned_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_deliveries_pickup_verified_by` FOREIGN KEY (`pickup_verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_deliveries_delivery_verified_by` FOREIGN KEY (`delivery_verified_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 11. Table: impact_logs (Donation Impact Tracker - Feature 14)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `impact_logs`;
CREATE TABLE `impact_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `food_listing_id` BIGINT UNSIGNED NOT NULL,
    `delivery_id` BIGINT UNSIGNED NOT NULL,
    `donor_id` BIGINT UNSIGNED NOT NULL,
    `ngo_id` BIGINT UNSIGNED NOT NULL,
    `weight_kg` DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT 'Rescued food in kg',
    `estimated_meals` INT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Meals provided to beneficiaries',
    `co2_saved_kg` DECIMAL(10, 2) NOT NULL DEFAULT 0.00 COMMENT 'CO2 emissions prevented (~2.5 kg CO2e per kg food)',
    `completed_at` TIMESTAMP NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `impact_logs_delivery_id_unique` (`delivery_id`),
    KEY `impact_logs_donor_id_index` (`donor_id`),
    KEY `impact_logs_ngo_id_index` (`ngo_id`),
    KEY `impact_logs_completed_at_index` (`completed_at`),
    CONSTRAINT `fk_impact_listing_id` FOREIGN KEY (`food_listing_id`) REFERENCES `food_listings` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_impact_delivery_id` FOREIGN KEY (`delivery_id`) REFERENCES `deliveries` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_impact_donor_id` FOREIGN KEY (`donor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_impact_ngo_id` FOREIGN KEY (`ngo_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 12. Table: reports (Admin Reports & Issue Resolution)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reporter_id` BIGINT UNSIGNED NOT NULL,
    `reported_user_id` BIGINT UNSIGNED NULL,
    `food_listing_id` BIGINT UNSIGNED NULL,
    `delivery_id` BIGINT UNSIGNED NULL,
    `report_type` ENUM('safety_violation', 'no_show', 'damaged_food', 'inaccurate_listing', 'unprofessional_behavior', 'other') NOT NULL,
    `description` TEXT NOT NULL,
    `evidence_photo` VARCHAR(255) NULL,
    `status` ENUM('pending', 'under_review', 'resolved', 'dismissed') NOT NULL DEFAULT 'pending',
    `resolved_by` BIGINT UNSIGNED NULL COMMENT 'Admin who investigated',
    `resolution_notes` TEXT NULL,
    `resolved_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `reports_reporter_id_foreign` (`reporter_id`),
    KEY `reports_reported_user_id_foreign` (`reported_user_id`),
    KEY `reports_listing_id_foreign` (`food_listing_id`),
    KEY `reports_delivery_id_foreign` (`delivery_id`),
    KEY `reports_resolved_by_foreign` (`resolved_by`),
    KEY `reports_status_index` (`status`),
    CONSTRAINT `fk_reports_reporter_id` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_reports_reported_user_id` FOREIGN KEY (`reported_user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_reports_listing_id` FOREIGN KEY (`food_listing_id`) REFERENCES `food_listings` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_reports_delivery_id` FOREIGN KEY (`delivery_id`) REFERENCES `deliveries` (`id`) ON DELETE SET NULL,
    CONSTRAINT `fk_reports_resolved_by` FOREIGN KEY (`resolved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 13. Table: activity_logs (Platform Audit Trail & Analytics)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `user_id` BIGINT UNSIGNED NULL,
    `action` VARCHAR(100) NOT NULL COMMENT 'e.g., listing_created, claim_approved, qr_verified',
    `entity_type` VARCHAR(100) NOT NULL COMMENT 'food_listing, food_claim, delivery, user',
    `entity_id` BIGINT UNSIGNED NOT NULL,
    `description` VARCHAR(255) NOT NULL,
    `ip_address` VARCHAR(45) NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `activity_logs_user_id_foreign` (`user_id`),
    KEY `activity_logs_action_index` (`action`),
    KEY `activity_logs_entity_index` (`entity_type`, `entity_id`),
    CONSTRAINT `fk_activity_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 14. Table: notifications (Laravel In-App Notifications)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
    `id` CHAR(36) NOT NULL,
    `type` VARCHAR(255) NOT NULL,
    `notifiable_type` VARCHAR(255) NOT NULL,
    `notifiable_id` BIGINT UNSIGNED NOT NULL,
    `data` TEXT NOT NULL,
    `read_at` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`, `notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 15. System Tables: cache, sessions, password resets, queues
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE `cache` (
    `key` VARCHAR(255) NOT NULL,
    `value` MEDIUMTEXT NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE `cache_locks` (
    `key` VARCHAR(255) NOT NULL,
    `owner` VARCHAR(255) NOT NULL,
    `expiration` INT NOT NULL,
    PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
    `email` VARCHAR(191) NOT NULL,
    `token` VARCHAR(255) NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
    `id` VARCHAR(191) NOT NULL,
    `user_id` BIGINT UNSIGNED NULL,
    `ip_address` VARCHAR(45) NULL,
    `user_agent` TEXT NULL,
    `payload` LONGTEXT NOT NULL,
    `last_activity` INT NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE `jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `queue` VARCHAR(191) NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `attempts` TINYINT UNSIGNED NOT NULL,
    `reserved_at` INT UNSIGNED NULL,
    `available_at` INT UNSIGNED NOT NULL,
    `created_at` INT UNSIGNED NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `uuid` VARCHAR(191) NOT NULL UNIQUE,
    `connection` TEXT NOT NULL,
    `queue` TEXT NOT NULL,
    `payload` LONGTEXT NOT NULL,
    `exception` LONGTEXT NOT NULL,
    `failed_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- ========================================================
-- Foundational Initial Seed Data
-- ========================================================

-- 1. Roles
INSERT INTO `roles` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Administrator', 'admin', 'Full platform management, verification approvals, dispute resolution, analytics'),
(2, 'Food Donor', 'donor', 'Restaurants, supermarkets, bakeries, individuals who list surplus food'),
(3, 'NGO / Charity', 'ngo', 'Verified charitable organizations, food banks, and shelters claiming donations'),
(4, 'Volunteer', 'volunteer', 'Community drivers and food rescuers handling food pickup and delivery');

-- 2. Food Categories
INSERT INTO `food_categories` (`id`, `name`, `slug`, `description`, `icon`) VALUES
(1, 'Cooked Meals', 'cooked-meals', 'Prepared dishes from restaurants, banquets, and caterers', 'bi-egg-fried'),
(2, 'Bakery & Bread', 'bakery-bread', 'Bread, pastries, cakes, and surplus baked items', 'bi-cake2'),
(3, 'Fresh Fruits & Vegetables', 'fresh-produce', 'Fresh farm produce, surplus fruits, and raw vegetables', 'bi-apple'),
(4, 'Packaged & Canned Goods', 'packaged-canned', 'Sealed shelf-stable items, dry groceries, and cans', 'bi-box-seam'),
(5, 'Dairy & Refrigerated', 'dairy-refrigerated', 'Milk, yogurt, cheese, and chilled perishables', 'bi-cup-straw'),
(6, 'Beverages', 'beverages', 'Juices, bottled water, tea, and non-alcoholic drinks', 'bi-cup-hot');

-- 3. Dietary Tags
INSERT INTO `dietary_tags` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Vegetarian', 'vegetarian', 'Contains no meat or seafood'),
(2, 'Vegan', 'vegan', 'Contains 100% plant-based ingredients'),
(3, 'Halal', 'halal', 'Prepared in accordance with Islamic dietary law'),
(4, 'Kosher', 'kosher', 'Prepared in accordance with Jewish dietary law'),
(5, 'Gluten-Free', 'gluten-free', 'Contains no wheat, barley, or rye'),
(6, 'Dairy-Free', 'dairy-free', 'Contains no milk or dairy products'),
(7, 'Nut-Free', 'nut-free', 'Free from tree nuts and peanuts');

-- 4. Sample Seed Users (Default Password for all: Password@123)
-- Verified bcrypt hash: $2y$12$GTkGp8WTI9gSzPoSqtp7HO6XivdvKqgnbQKjSXvop1jDtRkzAkpI2
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `email_verified_at`, `password`, `phone`, `city`, `latitude`, `longitude`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'System Administrator', 'admin@surplusbite.org', NOW(), '$2y$12$GTkGp8WTI9gSzPoSqtp7HO6XivdvKqgnbQKjSXvop1jDtRkzAkpI2', '+1-800-555-0199', 'Metropolis', 40.7128, -74.0060, 'active', NOW(), NOW()),
(2, 2, 'Grand Plaza Hotel Kitchen', 'donor@grandplaza.com', NOW(), '$2y$12$GTkGp8WTI9gSzPoSqtp7HO6XivdvKqgnbQKjSXvop1jDtRkzAkpI2', '+1-555-0144', 'Metropolis', 40.7150, -74.0020, 'active', NOW(), NOW()),
(3, 3, 'Hope Community Food Bank', 'ngo@hopefoodbank.org', NOW(), '$2y$12$GTkGp8WTI9gSzPoSqtp7HO6XivdvKqgnbQKjSXvop1jDtRkzAkpI2', '+1-555-0188', 'Metropolis', 40.7280, -73.9950, 'active', NOW(), NOW()),
(4, 4, 'Alex Rider (Volunteer)', 'volunteer@surplusbite.org', NOW(), '$2y$12$GTkGp8WTI9gSzPoSqtp7HO6XivdvKqgnbQKjSXvop1jDtRkzAkpI2', '+1-555-0177', 'Metropolis', 40.7200, -74.0000, 'active', NOW(), NOW()),
(5, 2, 'Green Earth Bakery & Cafe', 'donor@greenearth.com', NOW(), '$2y$12$GTkGp8WTI9gSzPoSqtp7HO6XivdvKqgnbQKjSXvop1jDtRkzAkpI2', '+1-555-0199', 'Metropolis', 40.7300, -73.9900, 'active', NOW(), NOW());

-- 5. Approved & Pending Verifications for Testing Feature 2
INSERT INTO `user_verifications` (`user_id`, `organization_name`, `registration_number`, `document_type`, `document_path`, `status`, `verified_by`, `notes`, `verified_at`, `created_at`, `updated_at`) VALUES
(2, 'Grand Plaza Hospitality Inc.', 'FOOD-HYG-2026-9812', 'Commercial Food Hygiene Certificate', 'verifications/sample_hygiene_cert.pdf', 'approved', 1, 'Commercial food safety license verified.', NOW(), NOW(), NOW()),
(3, 'Hope Community Relief Charity', 'NGO-REG-501C3-4412', 'Charity Registration Certificate', 'verifications/sample_charity_cert.pdf', 'approved', 1, 'Non-profit tax exempt certificate verified.', NOW(), NOW(), NOW()),
(5, 'Green Earth Organic Bakery Ltd.', 'BAKERY-LIC-2026-7731', 'Food Hygiene / Safety Certificate', 'verifications/pending_submission.pdf', 'pending', NULL, NULL, NULL, NOW(), NOW());
