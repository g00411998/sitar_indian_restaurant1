-- Create the database
CREATE DATABASE IF NOT EXISTS sitar_restaurant
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE sitar_restaurant;

-- 1. USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    user_id        INT AUTO_INCREMENT PRIMARY KEY,
    username       VARCHAR(50)  NOT NULL UNIQUE,
    email          VARCHAR(255) NOT NULL UNIQUE,
    password_hash  VARCHAR(255) NOT NULL,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. MENU ITEMS TABLE
CREATE TABLE IF NOT EXISTS menu_items (
    menu_item_id   INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(200) NOT NULL,
    description    TEXT,
    category       VARCHAR(50)  NOT NULL,   -- e.g. starter, main, dessert, drink
    price          DECIMAL(8,2) NOT NULL,
    image_path     VARCHAR(255),
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 3. ORDERS TABLE
CREATE TABLE IF NOT EXISTS orders (
    order_id       INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NULL,                -- NULL if guest order
    total_amount   DECIMAL(10,2) NOT NULL,
    status         VARCHAR(20) DEFAULT 'pending',  -- pending / preparing / done / cancelled
    order_date     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user
      FOREIGN KEY (user_id) REFERENCES users(user_id)
      ON DELETE SET NULL
) ENGINE=InnoDB;

-- 4. ORDER ITEMS TABLE
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id  INT AUTO_INCREMENT PRIMARY KEY,
    order_id       INT NOT NULL,
    menu_item_id   INT NOT NULL,
    quantity       INT NOT NULL DEFAULT 1,
    price          DECIMAL(8,2) NOT NULL,  -- price at time of order
    CONSTRAINT fk_order_items_order
      FOREIGN KEY (order_id) REFERENCES orders(order_id)
      ON DELETE CASCADE,
    CONSTRAINT fk_order_items_menu
      FOREIGN KEY (menu_item_id) REFERENCES menu_items(menu_item_id)
      ON DELETE RESTRICT
) ENGINE=InnoDB;

-- 5. REVIEWS TABLE
CREATE TABLE IF NOT EXISTS reviews (
    review_id      INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    menu_item_id   INT NOT NULL,
    rating         TINYINT NOT NULL,       -- 1–5
    review_text    TEXT,
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_user
      FOREIGN KEY (user_id) REFERENCES users(user_id)
      ON DELETE CASCADE,
    CONSTRAINT fk_reviews_menu
      FOREIGN KEY (menu_item_id) REFERENCES menu_items(menu_item_id)
      ON DELETE CASCADE
) ENGINE=InnoDB;

-- 6. MERCH TABLE
CREATE TABLE IF NOT EXISTS merch (
    merch_id       INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(200) NOT NULL,
    description    TEXT,
    price          DECIMAL(8,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    image_path     VARCHAR(255)
) ENGINE=InnoDB;

-- 7. MERCH ORDERS TABLE
CREATE TABLE IF NOT EXISTS merch_orders (
    merch_order_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    merch_id       INT NOT NULL,
    quantity       INT NOT NULL DEFAULT 1,
    price          DECIMAL(8,2) NOT NULL,  -- price at time of order
    order_date     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_merch_orders_user
      FOREIGN KEY (user_id) REFERENCES users(user_id)
      ON DELETE CASCADE,
    CONSTRAINT fk_merch_orders_merch
      FOREIGN KEY (merch_id) REFERENCES merch(merch_id)
      ON DELETE RESTRICT
) ENGINE=InnoDB;
