CREATE DATABASE IF NOT EXISTS bookstore_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookstore_db;
CREATE TABLE IF NOT EXISTS books (
    book_id   INT          AUTO_INCREMENT PRIMARY KEY,
    title     VARCHAR(200) NOT NULL,
    author    VARCHAR(150) NOT NULL,
    genre     VARCHAR(80)  DEFAULT 'General',
    price     DECIMAL(8,2) NOT NULL,
    stock     INT          NOT NULL DEFAULT 0,
    cover_url VARCHAR(300) DEFAULT '',
    added_on  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS orders (
    order_id      INT          AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(150) NOT NULL,
    customer_email VARCHAR(200) NOT NULL,
    book_id       INT          NOT NULL,
    quantity      INT          NOT NULL CHECK (quantity > 0),
    total_price   DECIMAL(10,2) NOT NULL,
    order_date    TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE RESTRICT
);
