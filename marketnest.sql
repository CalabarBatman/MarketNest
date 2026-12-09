-- ============================================================
-- MarketNest E-Commerce Database
-- 10 Tables total
--
-- HOW TO IMPORT:
--   1. Open phpMyAdmin at http://localhost/phpmyadmin
--   2. Create a database called "marketnest"
--   3. Click the SQL tab, paste this file, click Go
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- 1. user — stores customer accounts
--    Required fields: UserID (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `user` (
  `UserID`       int(11)      NOT NULL AUTO_INCREMENT,
  `Fname`        varchar(50)  DEFAULT NULL,
  `Lname`        varchar(50)  DEFAULT NULL,
  `PhoneNumber`  varchar(20)  DEFAULT NULL,
  `EmailAddress` varchar(100) DEFAULT NULL,
  `password`     varchar(255) DEFAULT NULL,  -- hashed with password_hash()
  `DOB`          date         DEFAULT NULL,
  `CreatedAt`    timestamp    NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`    varchar(100) NOT NULL DEFAULT 'self-registration',  -- who created this record
  PRIMARY KEY (`UserID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 2. admins — stores admin accounts (separate from customers)
--    Required fields: admin_id (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `admins` (
  `admin_id`  int(11)      NOT NULL AUTO_INCREMENT,
  `username`  varchar(50)  NOT NULL,
  `email`     varchar(100) NOT NULL,
  `password`  varchar(255) NOT NULL,  -- hashed with password_hash()
  `CreatedAt` timestamp    NOT NULL DEFAULT current_timestamp(),
  `CreatedBy` varchar(100) NOT NULL DEFAULT 'system',
  PRIMARY KEY (`admin_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Default admin account: username=admin, password=admin123
INSERT INTO `admins` (`username`, `email`, `password`, `CreatedBy`) VALUES
('admin', 'admin@marketnest.com', '$2y$10$PUeHsuOY6kT4QpNX9lbREuZCpWWVCJDFsRJMRQ97FfldlIrLp.o8K', 'system');

-- --------------------------------------------------------
-- 3. admin_settings — site-wide configuration set by admins
--    Required fields: setting_id (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `admin_settings` (
  `setting_id`    int(11)      NOT NULL AUTO_INCREMENT,
  `setting_key`   varchar(100) NOT NULL,   -- e.g. 'site_name', 'currency'
  `setting_value` text         DEFAULT NULL,
  `CreatedAt`     timestamp    NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`     varchar(100) NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`setting_id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Default site settings
INSERT INTO `admin_settings` (`setting_key`, `setting_value`, `CreatedBy`) VALUES
('site_name',    'MarketNest',  'admin'),
('currency',     'CAD',         'admin'),
('tax_rate',     '0.13',        'admin'),
('contact_email','admin@marketnest.com', 'admin'),
('show_reset_links', '1',        'admin');  -- demo mode: show password reset links on screen (no mail server on XAMPP)

-- --------------------------------------------------------
-- 4. category — product categories
--    Required fields: CategoryID (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `category` (
  `CategoryID`   int(11)      NOT NULL AUTO_INCREMENT,
  `CategoryType` varchar(50)  DEFAULT NULL,
  `CreatedAt`    timestamp    NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`    varchar(100) NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`CategoryID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `category` (`CategoryType`, `CreatedBy`) VALUES
('Electronics', 'admin'),
('Clothing',    'admin'),
('Books',       'admin'),
('Home',        'admin'),
('Sports',      'admin');

-- --------------------------------------------------------
-- 5. products — items for sale in the store
--    Required fields: product_id (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `products` (
  `product_id`   int(11)       NOT NULL AUTO_INCREMENT,
  `product_name` varchar(150)  NOT NULL,
  `category`     varchar(100)  NOT NULL,  -- matches CategoryType from category table
  `price`        decimal(10,2) NOT NULL CHECK (`price` >= 0),
  `stock`        int(11)       NOT NULL DEFAULT 0 CHECK (`stock` >= 0),
  `description`  text          DEFAULT NULL,
  `image`        varchar(255)  DEFAULT NULL,  -- filename in assets/images/products/
  `CreatedAt`    timestamp     NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`    varchar(100)  NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Sample products so the site has data right away
INSERT INTO `products` (`product_name`, `category`, `price`, `stock`, `description`, `CreatedBy`) VALUES
('Wireless Headphones',  'Electronics', 129.99, 23, 'High-quality over-ear headphones with noise cancellation.',      'admin'),
('Running Shoes',        'Sports',       89.99, 15, 'Lightweight and breathable running shoes for all terrains.',      'admin'),
('JavaScript Book',      'Books',        39.99,  8, 'Complete guide to modern JavaScript programming.',               'admin'),
('Coffee Maker',         'Home',         59.99, 12, 'Automatic drip coffee maker with programmable timer.',           'admin'),
('Bluetooth Speaker',    'Electronics',  79.99, 20, 'Portable speaker with 12-hour battery life.',                   'admin'),
('Yoga Mat',             'Sports',       29.99, 30, 'Non-slip, eco-friendly yoga mat, 6mm thick.',                   'admin'),
('Mystery Novel',        'Books',        14.99, 25, 'A gripping mystery set in 1920s London.',                       'admin'),
('Desk Lamp',            'Home',         44.99, 18, 'LED desk lamp with adjustable brightness.',                     'admin'),
('Smartwatch',           'Electronics', 199.99, 10, 'Fitness tracking smartwatch with heart rate monitor.',          'admin'),
('T-Shirt (Blue)',       'Clothing',     24.99, 50, 'Comfortable 100% cotton t-shirt, blue colour.',                 'admin'),
('Cooking Pot Set',      'Home',         69.99,  7, 'Set of 5 non-stick pots and pans.',                            'admin'),
('Water Bottle',         'Sports',       19.99, 40, 'Insulated stainless steel water bottle, 1L.',                  'admin');

-- --------------------------------------------------------
-- 6. inventory — tracks stock levels separately from products
--    Required fields: inventory_id (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `inventory` (
  `inventory_id` int(11)      NOT NULL AUTO_INCREMENT,
  `product_id`   int(11)      NOT NULL,
  `stock`        int(11)      NOT NULL DEFAULT 0 CHECK (`stock` >= 0),
  `status`       varchar(20)  NOT NULL DEFAULT 'In Stock',
  `CreatedAt`    timestamp    NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`    varchar(100) NOT NULL DEFAULT 'admin',
  PRIMARY KEY (`inventory_id`),
  UNIQUE KEY `product_id` (`product_id`),   -- one inventory row per product
  CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create inventory rows for all 12 sample products
INSERT INTO `inventory` (`product_id`, `stock`, `status`, `CreatedBy`) VALUES
(1, 23, 'In Stock', 'admin'), (2, 15, 'In Stock', 'admin'), (3, 8,  'Low Stock', 'admin'),
(4, 12, 'In Stock', 'admin'), (5, 20, 'In Stock', 'admin'), (6, 30, 'In Stock',  'admin'),
(7, 25, 'In Stock', 'admin'), (8, 18, 'In Stock', 'admin'), (9, 10, 'Low Stock', 'admin'),
(10, 50,'In Stock', 'admin'), (11, 7, 'Low Stock','admin'), (12,40, 'In Stock',  'admin');

-- --------------------------------------------------------
-- 7. orders — one row per order placed
--    Required fields: order_number (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `orders` (
  `order_number`  varchar(20)   NOT NULL,
  `UserID`        int(11)       DEFAULT NULL,  -- which customer placed it (NULL if account deleted)
  `customer_name` varchar(100)  NOT NULL,
  `email`         varchar(255)  NOT NULL,
  `address`       varchar(255)  DEFAULT NULL,
  `order_date`    date          NOT NULL,
  `total`         decimal(10,2) NOT NULL CHECK (`total` >= 0),
  `status`        varchar(20)   NOT NULL DEFAULT 'Pending',
  `CreatedAt`     timestamp     NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`     varchar(100)  NOT NULL DEFAULT 'customer',
  PRIMARY KEY (`order_number`),
  KEY `UserID` (`UserID`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 8. order_items — the individual products inside each order
--    Required fields: item_id (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `order_items` (
  `item_id`      int(11)       NOT NULL AUTO_INCREMENT,
  `order_number` varchar(20)   NOT NULL,
  `product_id`   int(11)       NOT NULL,
  `quantity`     int(11)       NOT NULL,
  `price`        decimal(10,2) NOT NULL,  -- price at time of purchase (snapshot)
  `CreatedAt`    timestamp     NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`    varchar(100)  NOT NULL DEFAULT 'customer',
  PRIMARY KEY (`item_id`),
  KEY `order_number` (`order_number`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_number`) REFERENCES `orders` (`order_number`) ON DELETE CASCADE,
  CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 9. addresses — shipping addresses saved by users
--    Required fields: address_id (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `addresses` (
  `address_id`  int(11)      NOT NULL AUTO_INCREMENT,
  `UserID`      int(11)      NOT NULL,
  `street`      varchar(150) NOT NULL,
  `city`        varchar(100) NOT NULL,
  `postal_code` varchar(20)  NOT NULL,
  `CreatedAt`   timestamp    NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`   varchar(100) NOT NULL DEFAULT 'customer',
  PRIMARY KEY (`address_id`),
  KEY `UserID` (`UserID`),
  CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------
-- 10. cart — persistent shopping cart (one row per product per user)
--     Required fields: cart_id (unique ID), CreatedAt (timestamp), CreatedBy
-- --------------------------------------------------------
CREATE TABLE `cart` (
  `cart_id`    int(11)      NOT NULL AUTO_INCREMENT,
  `UserID`     int(11)      NOT NULL,
  `product_id` int(11)      NOT NULL,
  `quantity`   int(11)      NOT NULL DEFAULT 1,
  `CreatedAt`  timestamp    NOT NULL DEFAULT current_timestamp(),
  `CreatedBy`  varchar(100) NOT NULL DEFAULT 'customer',
  PRIMARY KEY (`cart_id`),
  KEY `UserID` (`UserID`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`UserID`) REFERENCES `user` (`UserID`) ON DELETE CASCADE,
  CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`product_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

COMMIT;
