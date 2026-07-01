-- =============================================
-- Database: paragon_db
-- Company Profile + Mini E-Commerce
-- Versi lengkap dari awal (fresh install)
-- =============================================

DROP DATABASE IF EXISTS `paragon_db`;
CREATE DATABASE `paragon_db`
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_general_ci;

USE `paragon_db`;

-- =============================================
-- 1. TABEL users
-- =============================================

CREATE TABLE `users` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `name`       VARCHAR(100)            NOT NULL,
    `email`      VARCHAR(100)            NOT NULL,
    `password`   VARCHAR(255)            NOT NULL,
    `role`       ENUM('admin','superadmin') NOT NULL DEFAULT 'admin',
    `google_id`  VARCHAR(100)            NULL DEFAULT NULL,
    `avatar`     VARCHAR(255)            NULL DEFAULT NULL,
    `login_type` ENUM('manual','google') NOT NULL DEFAULT 'manual',
    `last_login` DATETIME                NULL DEFAULT NULL,
    `is_active`  TINYINT(1)              NOT NULL DEFAULT 1,
    `created_at` DATETIME                NULL,
    `updated_at` DATETIME                NULL,
    UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- 2. TABEL company
-- =============================================

CREATE TABLE `company` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(200) NOT NULL,
    `tagline`     VARCHAR(255) NULL,
    `description` TEXT         NULL,
    `vision`      TEXT         NULL,
    `mission`     TEXT         NULL,
    `address`     TEXT         NULL,
    `email`       VARCHAR(100) NULL,
    `phone`       VARCHAR(50)  NULL,
    `logo`        VARCHAR(255) NULL,
    `hero_image`  VARCHAR(255) NULL,
    `created_at`  DATETIME     NULL,
    `updated_at`  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- 3. TABEL services
-- =============================================

CREATE TABLE `services` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `title`       VARCHAR(200) NOT NULL,
    `description` TEXT         NULL,
    `icon`        VARCHAR(100) NULL,
    `image`       VARCHAR(255) NULL,
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `sort_order`  INT          NOT NULL DEFAULT 0,
    `created_at`  DATETIME     NULL,
    `updated_at`  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- 4. TABEL gallery
-- =============================================

CREATE TABLE `gallery` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `title`       VARCHAR(200) NOT NULL,
    `description` TEXT         NULL,
    `image`       VARCHAR(255) NOT NULL,
    `category`    VARCHAR(100) NULL,
    `is_active`   TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`  DATETIME     NULL,
    `updated_at`  DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- 5. TABEL product_categories
-- =============================================

CREATE TABLE `product_categories` (
    `id`          INT AUTO_INCREMENT PRIMARY KEY,
    `name`        VARCHAR(100) NOT NULL,
    `slug`        VARCHAR(120) NOT NULL,
    `description` TEXT         NULL,
    `status`      TINYINT(1)   NOT NULL DEFAULT 1,
    `created_at`  DATETIME     NULL,
    `updated_at`  DATETIME     NULL,
    UNIQUE KEY `uq_category_slug` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- 6. TABEL products
-- =============================================

CREATE TABLE `products` (
    `id`                INT AUTO_INCREMENT PRIMARY KEY,
    `category_id`       INT           NULL DEFAULT NULL,
    `name`              VARCHAR(200)  NOT NULL,
    `slug`              VARCHAR(220)  NOT NULL,
    `short_description` VARCHAR(500)  NULL,
    `description`       TEXT          NULL,
    `price`             DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `stock`             INT           NOT NULL DEFAULT 0,
    `image`             VARCHAR(255)  NULL,
    `status`            TINYINT(1)    NOT NULL DEFAULT 1,
    `created_at`        DATETIME      NULL,
    `updated_at`        DATETIME      NULL,
    UNIQUE KEY `uq_product_slug` (`slug`),
    KEY `idx_product_category` (`category_id`),
    CONSTRAINT `fk_product_category`
        FOREIGN KEY (`category_id`) REFERENCES `product_categories` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- 7. TABEL customers
-- =============================================

CREATE TABLE `customers` (
    `id`         INT AUTO_INCREMENT PRIMARY KEY,
    `google_id`  VARCHAR(100) NULL DEFAULT NULL,
    `name`       VARCHAR(150) NOT NULL,
    `email`      VARCHAR(150) NULL,
    `phone`      VARCHAR(20)  NULL,
    `address`    TEXT         NULL,
    `avatar`     VARCHAR(255) NULL,
    `created_at` DATETIME     NULL,
    `updated_at` DATETIME     NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- 8. TABEL orders
-- =============================================

CREATE TABLE `orders` (
    `id`               INT AUTO_INCREMENT PRIMARY KEY,
    `order_no`         VARCHAR(30)   NOT NULL,
    `customer_id`      INT           NULL DEFAULT NULL,
    `customer_name`    VARCHAR(150)  NOT NULL,
    `customer_phone`   VARCHAR(20)   NOT NULL,
    `customer_address` TEXT          NULL,
    `total_amount`     DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `status`           ENUM('pending','processed','completed','cancelled') NOT NULL DEFAULT 'pending',
    `notes`            TEXT          NULL,
    `created_at`       DATETIME      NULL,
    `updated_at`       DATETIME      NULL,
    UNIQUE KEY `uq_order_no` (`order_no`),
    KEY `idx_order_customer` (`customer_id`),
    KEY `idx_order_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- 9. TABEL order_details
-- =============================================

CREATE TABLE `order_details` (
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `order_id`     INT           NOT NULL,
    `product_id`   INT           NULL DEFAULT NULL,
    `product_name` VARCHAR(200)  NOT NULL,
    `qty`          INT           NOT NULL DEFAULT 1,
    `price`        DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    `subtotal`     DECIMAL(15,2) NOT NULL DEFAULT 0.00,
    KEY `idx_detail_order` (`order_id`),
    KEY `idx_detail_product` (`product_id`),
    CONSTRAINT `fk_detail_order`
        FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_detail_product`
        FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- =============================================
-- DATA AWAL
-- =============================================

-- Admin user
-- password: admin123  (bcrypt hash)
INSERT INTO `users` (`name`, `email`, `password`, `role`, `login_type`, `is_active`, `created_at`, `updated_at`) VALUES
('Super Admin', 'admin@paragon.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin', 'manual', 1, NOW(), NOW());

-- Company profile
INSERT INTO `company` (`name`, `tagline`, `description`, `vision`, `mission`, `address`, `email`, `phone`, `logo`, `created_at`, `updated_at`) VALUES
(
    'PT Paragon Technology and Innovation',
    'Untuk Kebaikan yang Lebih Besar',
    'PT Paragon Technology and Innovation adalah perusahaan kecantikan halal terkemuka di Indonesia yang berdiri sejak 1985. Selama lebih dari 40 tahun, Paragon telah berkembang menjadi salah satu produsen kosmetik terbesar di Asia Tenggara.',
    'Menjadi perusahaan kecantikan bertujuan mulia (purposeful beauty tech company) yang memberikan dampak positif bagi masyarakat dan dunia melalui inovasi teknologi kecantikan yang berkelanjutan.',
    '1. Mengembangkan produk kecantikan halal berkualitas tinggi dengan inovasi sains dan teknologi terdepan.\n2. Memberdayakan perempuan Indonesia melalui produk, program pendidikan, dan pemberdayaan ekonomi.\n3. Menjaga kelestarian lingkungan melalui praktik bisnis yang bertanggung jawab dan berkelanjutan.',
    'Jl. Swadarma Raya, Kampung Baru IV No. 1, Ulujami, Pesanggrahan, Jakarta Selatan 12250',
    'info@paragon-innovation.com',
    '+62 21 7884 5000',
    'paragon_logo.svg',
    NOW(), NOW()
);

-- Contoh kategori produk
INSERT INTO `product_categories` (`name`, `slug`, `description`, `status`, `created_at`, `updated_at`) VALUES
('Skincare',    'skincare',    'Produk perawatan kulit',       1, NOW(), NOW()),
('Haircare',    'haircare',    'Produk perawatan rambut',      1, NOW(), NOW()),
('Makeup',      'makeup',      'Produk riasan wajah',          1, NOW(), NOW()),
('Bodycare',    'bodycare',    'Produk perawatan tubuh',       1, NOW(), NOW());
