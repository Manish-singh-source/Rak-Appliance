-- RAK Appliances – Database Schema
-- Database: rak_appliances
-- Engine: InnoDB | Charset: utf8mb4 | Collation: utf8mb4_unicode_ci
-- Safe to re-import: uses IF NOT EXISTS, does NOT drop tables or existing data.

CREATE DATABASE IF NOT EXISTS `rak_appliances`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE `rak_appliances`;

-- ─────────────────────────────────────────────────────────────
-- TABLE: admins
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admins` (
    `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`          VARCHAR(120)  NOT NULL,
    `email`         VARCHAR(180)  NOT NULL,
    `password`      VARCHAR(255)  NOT NULL,
    `status`        ENUM('active','inactive') NOT NULL DEFAULT 'active',
    `last_login_at` DATETIME      NULL,
    `created_at`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_admins_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- TABLE: admin_password_resets
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin_password_resets` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `admin_id`   INT UNSIGNED NOT NULL,
    `token_hash` VARCHAR(64)  NOT NULL,
    `expires_at` DATETIME     NOT NULL,
    `used_at`    DATETIME     NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_apr_admin_id` (`admin_id`),
    KEY `idx_apr_token_hash` (`token_hash`),
    CONSTRAINT `fk_apr_admin` FOREIGN KEY (`admin_id`)
        REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- TABLE: admin_remember_tokens
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin_remember_tokens` (
    `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `admin_id`   INT UNSIGNED NOT NULL,
    `selector`   VARCHAR(24)  NOT NULL,
    `token_hash` VARCHAR(64)  NOT NULL,
    `expires_at` DATETIME     NOT NULL,
    `created_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_art_selector` (`selector`),
    KEY `idx_art_admin_id` (`admin_id`),
    CONSTRAINT `fk_art_admin` FOREIGN KEY (`admin_id`)
        REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- TABLE: registrations
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `registrations` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference_number` VARCHAR(20)  NOT NULL,
    `full_name`        VARCHAR(120) NOT NULL,
    `company_name`     VARCHAR(120) NULL,
    `mobile`           VARCHAR(20)  NOT NULL,
    `email`            VARCHAR(180) NOT NULL,
    `state`            VARCHAR(80)  NOT NULL,
    `city`             VARCHAR(80)  NOT NULL,
    `address`          TEXT         NOT NULL,
    `product`          ENUM('Mixer Grinder','Mixer Motor','Home Appliances','Other') NOT NULL,
    `quantity`         INT UNSIGNED NOT NULL,
    `purchase_type`    ENUM('Personal','Wholesale','Retail') NULL DEFAULT NULL,
    `message`          TEXT         NULL,
    `status`           ENUM('New','Contacted','In Progress','Closed','Spam') NOT NULL DEFAULT 'New',
    `idempotency_key`  VARCHAR(64)  NULL,
    `archived_at`      DATETIME     NULL,
    `deleted_at`       DATETIME     NULL,
    `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_reg_reference` (`reference_number`),
    UNIQUE KEY `uq_reg_idempotency` (`idempotency_key`),
    KEY `idx_reg_email` (`email`),
    KEY `idx_reg_mobile` (`mobile`),
    KEY `idx_reg_status` (`status`),
    KEY `idx_reg_product` (`product`),
    KEY `idx_reg_purchase_type` (`purchase_type`),
    KEY `idx_reg_created_at` (`created_at`),
    KEY `idx_reg_archived_at` (`archived_at`),
    KEY `idx_registrations_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- TABLE: contact_submissions
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `contact_submissions` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `reference_number` VARCHAR(20)  NOT NULL,
    `name`             VARCHAR(120) NOT NULL,
    `email`            VARCHAR(180) NOT NULL,
    `phone`            VARCHAR(20)  NULL,
    `subject`          VARCHAR(255) NULL,
    `message`          TEXT         NOT NULL,
    `source`           ENUM('contact_form','business_enquiry','motor_enquiry','get_in_touch') NOT NULL,
    `product_interest` VARCHAR(120) NULL,
    `status`           ENUM('New','Contacted','In Progress','Resolved','Closed','Spam') NOT NULL DEFAULT 'New',
    `read_at`          DATETIME     NULL,
    `idempotency_key`  VARCHAR(64)  NULL,
    `archived_at`      DATETIME     NULL,
    `deleted_at`       DATETIME     NULL,
    `created_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cs_reference` (`reference_number`),
    UNIQUE KEY `uq_cs_idempotency` (`idempotency_key`),
    KEY `idx_cs_email` (`email`),
    KEY `idx_cs_source` (`source`),
    KEY `idx_cs_status` (`status`),
    KEY `idx_cs_product_interest` (`product_interest`),
    KEY `idx_cs_created_at` (`created_at`),
    KEY `idx_cs_read_at` (`read_at`),
    KEY `idx_cs_archived_at` (`archived_at`),
    KEY `idx_contact_submissions_deleted_at` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- TABLE: registration_notes
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `registration_notes` (
    `id`              INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `registration_id` INT UNSIGNED NOT NULL,
    `admin_id`        INT UNSIGNED NOT NULL,
    `note`            TEXT         NOT NULL,
    `created_at`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_rn_registration_id` (`registration_id`),
    KEY `idx_rn_admin_id` (`admin_id`),
    CONSTRAINT `fk_rn_registration` FOREIGN KEY (`registration_id`)
        REFERENCES `registrations` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_rn_admin` FOREIGN KEY (`admin_id`)
        REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- TABLE: contact_notes
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `contact_notes` (
    `id`                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `contact_submission_id` INT UNSIGNED NOT NULL,
    `admin_id`              INT UNSIGNED NOT NULL,
    `note`                  TEXT         NOT NULL,
    `created_at`            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`            DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_cn_submission_id` (`contact_submission_id`),
    KEY `idx_cn_admin_id` (`admin_id`),
    CONSTRAINT `fk_cn_submission` FOREIGN KEY (`contact_submission_id`)
        REFERENCES `contact_submissions` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_cn_admin` FOREIGN KEY (`admin_id`)
        REFERENCES `admins` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- TABLE: notification_logs
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `notification_logs` (
    `id`                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `submission_type`   ENUM('registration','contact_submission') NOT NULL,
    `submission_id`     INT UNSIGNED NOT NULL,
    `notification_type` VARCHAR(60)  NOT NULL,
    `delivery_status`   ENUM('pending','sent','failed') NOT NULL DEFAULT 'pending',
    `attempt_count`     TINYINT UNSIGNED NOT NULL DEFAULT 0,
    `error_message`     TEXT         NULL,
    `sent_at`           DATETIME     NULL,
    `created_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `idx_nl_submission` (`submission_type`, `submission_id`),
    KEY `idx_nl_status` (`delivery_status`),
    KEY `idx_nl_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ─────────────────────────────────────────────────────────────
-- TABLE: rate_limits
-- ─────────────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `rate_limits` (
    `id`               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    `identifier`       VARCHAR(255) NOT NULL,
    `action`           VARCHAR(60)  NOT NULL,
    `attempts`         TINYINT UNSIGNED NOT NULL DEFAULT 1,
    `first_attempt_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `blocked_until`    DATETIME     NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_rl_identifier_action` (`identifier`, `action`),
    KEY `idx_rl_blocked_until` (`blocked_until`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
