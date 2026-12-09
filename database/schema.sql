-- =============================================================================
-- New Ganesh Fashion - Sanitized MySQL/MariaDB Database Schema
-- =============================================================================
-- Schema definitions derived from the PHP application queries.
-- Intentionally contains NO production data, NO admin credentials, NO password
-- hashes, and NO customer records.
-- =============================================================================

CREATE DATABASE IF NOT EXISTS `shop_db`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `shop_db`;

-- -----------------------------------------------------------------------------
-- Table: admins
-- Used by: admin/admin_login.php, admin/register_admin.php,
--          admin/admin_accounts.php, admin/update_profile.php,
--          components/admin_header.php
-- Note: Passwords are checked via SHA-1 in the existing PHP code.
--       Create your own local admin account after importing this schema.
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admins` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(20) NOT NULL,
  `password` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admins_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: users
-- Used by: user_register.php, user_login.php, update_user.php,
--          components/user_header.php, admin/users_accounts.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(20) NOT NULL,
  `email` VARCHAR(50) NOT NULL,
  `password` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_users_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: products
-- Used by: home.php, shop.php, quick_view.php, category.php, search_page.php,
--          admin/products.php, admin/update_product.php, admin/dashboard.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `products` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `details` VARCHAR(500) NOT NULL,
  `price` INT NOT NULL,
  `image_01` VARCHAR(100) NOT NULL,
  `image_02` VARCHAR(100) NOT NULL,
  `image_03` VARCHAR(100) NOT NULL,
  `is_new_arrival` TINYINT(1) NOT NULL DEFAULT 0,
  `category` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_products_category` (`category`),
  KEY `idx_products_new_arrival` (`is_new_arrival`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: cart
-- Used by: components/wishlist_cart.php, cart.php, checkout.php,
--          components/user_header.php, admin/products.php, admin/users_accounts.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `cart` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `pid` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `price` INT NOT NULL,
  `quantity` INT NOT NULL,
  `image` VARCHAR(100) NOT NULL,
  `size` VARCHAR(10) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cart_user_id` (`user_id`),
  KEY `idx_cart_pid` (`pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: wishlist
-- Used by: components/wishlist_cart.php, wishlist.php,
--          components/user_header.php, admin/products.php, admin/users_accounts.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `wishlist` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `pid` INT NOT NULL,
  `name` VARCHAR(100) NOT NULL,
  `price` INT NOT NULL,
  `image` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_wishlist_user_id` (`user_id`),
  KEY `idx_wishlist_pid` (`pid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: orders
-- Used by: checkout.php, orders.php, admin/placed_orders.php,
--          admin/dashboard.php, admin/users_accounts.php
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `orders` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `name` VARCHAR(20) NOT NULL,
  `number` VARCHAR(10) NOT NULL,
  `email` VARCHAR(50) NOT NULL,
  `method` VARCHAR(50) NOT NULL,
  `address` VARCHAR(500) NOT NULL,
  `total_products` VARCHAR(1000) NOT NULL,
  `total_price` INT NOT NULL,
  `placed_on` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `payment_status` VARCHAR(20) NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`id`),
  KEY `idx_orders_user_id` (`user_id`),
  KEY `idx_orders_payment_status` (`payment_status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -----------------------------------------------------------------------------
-- Table: messages
-- Used by: contact.php, admin/messages.php, admin/dashboard.php,
--          admin/users_accounts.php
-- Note: user_id may be 0/empty for guest submissions from contact.php, so no
--       foreign key constraint is enforced on user_id.
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `messages` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `user_id` INT NOT NULL DEFAULT 0,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL,
  `number` VARCHAR(12) NOT NULL,
  `message` VARCHAR(500) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_messages_user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =============================================================================
-- OPTIONAL FICTIONAL SAMPLE DATA (Uncomment to populate sample clothing items)
-- =============================================================================
-- INSERT INTO `products`
--   (`name`, `details`, `price`, `image_01`, `image_02`, `image_03`, `is_new_arrival`, `category`)
-- VALUES
--   ('Sample Cotton T-Shirt', 'Breathable everyday cotton crew-neck tee.', 799, 'tshirt2.1.avif', 'tshirt2.2.avif', 'tshirt2.3.avif', 1, 'tshirt'),
--   ('Sample Check Shirt', 'Classic tailored casual check shirt.', 1299, 'Checks1.1', 'Checks1.2', 'Checks1.3', 1, 'shirt'),
--   ('Sample Denim Jacket', 'Structured outerwear jacket for cool weather.', 2499, 'jacket2.avif', 'jacket2.2.avif', 'jacket2.3.avif', 0, 'jacket');
--
-- To create a local admin account for testing /admin/admin_login.php, insert a
-- row into `admins` using a locally chosen username and SHA1('your_local_password'):
-- INSERT INTO `admins` (`name`, `password`) VALUES ('localadmin', SHA1('change_this_local_password'));
