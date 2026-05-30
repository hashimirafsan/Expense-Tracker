-- ============================================================
-- Expense Tracker - Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS expense_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE expense_tracker;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)        NOT NULL,
    email       VARCHAR(150) UNIQUE NOT NULL,
    password    VARCHAR(255)        NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Transactions table
CREATE TABLE IF NOT EXISTS transactions (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT                             NOT NULL,
    type        ENUM('income','expense')        NOT NULL,
    category    VARCHAR(100)                    NOT NULL,
    amount      DECIMAL(12, 2)                  NOT NULL,
    description VARCHAR(255),
    date        DATE                            NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Categories table (pre-seeded)
CREATE TABLE IF NOT EXISTS categories (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    name    VARCHAR(100)             NOT NULL,
    type    ENUM('income','expense') NOT NULL,
    icon    VARCHAR(10) DEFAULT '💰'
);

-- Seed default categories
INSERT INTO categories (name, type, icon) VALUES
-- Income
('Salary',          'income',  '💼'),
('Freelance',       'income',  '💻'),
('Business',        'income',  '🏢'),
('Investment',      'income',  '📈'),
('Gift',            'income',  '🎁'),
('Other Income',    'income',  '💰'),
-- Expense
('Food & Dining',   'expense', '🍔'),
('Rent / Housing',  'expense', '🏠'),
('Transport',       'expense', '🚗'),
('Shopping',        'expense', '🛍️'),
('Healthcare',      'expense', '🏥'),
('Entertainment',   'expense', '🎬'),
('Education',       'expense', '📚'),
('Utilities',       'expense', '💡'),
('Subscriptions',   'expense', '📱'),
('Other Expense',   'expense', '💸');
