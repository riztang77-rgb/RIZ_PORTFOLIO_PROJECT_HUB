CREATE DATABASE IF NOT EXISTS rizz_store
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE rizz_store;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL UNIQUE,
    phone_verified TINYINT(1) NOT NULL DEFAULT 0,
    phone_otp_hash VARCHAR(255) DEFAULT NULL,
    phone_otp_expires_at DATETIME DEFAULT NULL,
    phone_otp_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL UNIQUE,
    price INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_no VARCHAR(40) NOT NULL UNIQUE,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(80) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(300) NOT NULL,
    city VARCHAR(80) NOT NULL,
    total BIGINT UNSIGNED NOT NULL,
    status ENUM(
        'pending',
        'paid',
        'processing',
        'shipped',
        'completed',
        'cancelled'
    ) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(120) NOT NULL,
    unit_price INT UNSIGNED NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    subtotal BIGINT UNSIGNED NOT NULL,

    CONSTRAINT fk_items_order
        FOREIGN KEY (order_id)
        REFERENCES orders(id)
        ON DELETE CASCADE,

    CONSTRAINT fk_items_product
        FOREIGN KEY (product_id)
        REFERENCES products(id)
        ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO products (name, price) VALUES
('Aurora Buds 2',299000),
('Aurora Buds 3',449000),
('Aurora Duffle Bag',389000),
('Aurora Fit Pro Watch',799000),
('Aurora Shades Pro',249000),
('Aurora SoundBar',899000),
('Aurora Watch Ultra',1299000),
('Aurora X1 Headphones',699000),
('Hoodie Oversize Black',279000),
('Mini Speaker',159000),
('Power Bank 20K',329000),
('Smartwatch',499000),
('Speaker',399000),
('Travel Backpack',359000),
('Wireless Charger',189000),
('Aksesoris',129000),
('Lifestyle',199000)
ON DUPLICATE KEY UPDATE price = VALUES(price);