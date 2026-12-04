CREATE DATABASE IF NOT EXISTS modelautoshop
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE modelautoshop;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    slug VARCHAR(120) NOT NULL,
    name VARCHAR(180) NOT NULL,
    manufacturer VARCHAR(100) NOT NULL,
    car_brand VARCHAR(100) NOT NULL,
    car_model VARCHAR(180) NOT NULL,
    price DECIMAL(10, 2) UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    image_alt VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    finish VARCHAR(100) NULL,
    product_level VARCHAR(100) NULL,
    scale VARCHAR(20) NOT NULL,
    stock_status VARCHAR(160) NOT NULL,
    action_label VARCHAR(40) NOT NULL DEFAULT 'Add to cart',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_products_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    display_name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO products (
    slug, name, manufacturer, car_brand, car_model, price,
    image_path, image_alt, description, finish, product_level,
    scale, stock_status, action_label
) VALUES
(
    'lamborghini-countach',
    'POP RACE Lamborghini Countach LP-800-4 Blu Hal',
    'POP RACE',
    'Lamborghini',
    'Lamborghini Countach LP-800-4',
    19.99,
    'Images/POP-RACE-Lamborghini-Countach-LP-800-4-Blu-Hal.png',
    'POP RACE Lamborghini Countach LP-800-4 Blu Hal',
    'A detailed die-cast tribute to Lamborghini''s angular modern supercar, finished in the striking Blu Hal colour.',
    'Blu Hal',
    NULL,
    '1:64',
    'In stock — ready to ship',
    'Add to cart'
),
(
    'lbwk-nissan-skyline',
    'LBWK Nissan Skyline MiniGT',
    'MiniGT',
    'Nissan',
    'LBWK Nissan Skyline',
    17.99,
    'Images/LBWK-Nissan-Skyline-MiniGT.png',
    'LBWK Nissan Skyline by MiniGT',
    'Liberty Walk styling meets an iconic Nissan Skyline in this collector-focused MiniGT model.',
    'Detailed collector edition',
    NULL,
    '1:64',
    'Pre-order — available soon',
    'Pre-order'
),
(
    'bugatti-chiron',
    'Bugatti Chiron Super Sport',
    'AUTOart',
    'Bugatti',
    'Bugatti Chiron Super Sport',
    1499.00,
    'Images/Bugatti-Chiron-Super-Sport.png',
    'Bugatti Chiron Super Sport model car',
    'A premium, highly detailed model of Bugatti''s extraordinary longtail hypercar, made for a standout display collection.',
    NULL,
    'Premium collector model',
    '1:18',
    'In stock — limited availability',
    'Add to cart'
)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    manufacturer = VALUES(manufacturer),
    car_brand = VALUES(car_brand),
    car_model = VALUES(car_model),
    price = VALUES(price),
    image_path = VALUES(image_path),
    image_alt = VALUES(image_alt),
    description = VALUES(description),
    finish = VALUES(finish),
    product_level = VALUES(product_level),
    scale = VALUES(scale),
    stock_status = VALUES(stock_status),
    action_label = VALUES(action_label);
