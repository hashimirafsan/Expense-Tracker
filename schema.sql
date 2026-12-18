
-- ============================================================
-- Expense Tracker - Database Schema
-- Fresh installation
-- ============================================================

SET NAMES utf8mb4;

-- ------------------------------------------------------------
-- Users table
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Categories table
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    type ENUM('income','expense') NOT NULL,
    icon VARCHAR(10) DEFAULT '?'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Transactions table
-- ------------------------------------------------------------

CREATE TABLE IF NOT EXISTS transactions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    type ENUM('income','expense') NOT NULL,
    category VARCHAR(100) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    description VARCHAR(255) DEFAULT NULL,
    date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    KEY user_id (user_id),
    CONSTRAINT fk_transactions_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- Default categories
-- ------------------------------------------------------------

INSERT INTO categories (name, type, icon)
SELECT seed.name, seed.type, seed.icon
FROM (
    SELECT 'Salary' AS name, 'income' AS type, '💼' AS icon
    UNION ALL SELECT 'Freelance', 'income', '💻'
    UNION ALL SELECT 'Business', 'income', '🏢'
    UNION ALL SELECT 'Investment', 'income', '📈'
    UNION ALL SELECT 'Gift', 'income', '🎁'
    UNION ALL SELECT 'Other Income', 'income', '💰'
    UNION ALL SELECT 'Food & Dining', 'expense', '🍔'
    UNION ALL SELECT 'Rent / Housing', 'expense', '🏠'
    UNION ALL SELECT 'Transport', 'expense', '🚗'
    UNION ALL SELECT 'Shopping', 'expense', '🛍️'
    UNION ALL SELECT 'Healthcare', 'expense', '🏥'
    UNION ALL SELECT 'Entertainment', 'expense', '🎬'
    UNION ALL SELECT 'Education', 'expense', '📚'
    UNION ALL SELECT 'Utilities', 'expense', '💡'
    UNION ALL SELECT 'Subscriptions', 'expense', '📱'
    UNION ALL SELECT 'Other Expense', 'expense', '💸'
) AS seed
WHERE NOT EXISTS (
    SELECT 1
    FROM categories existing
    WHERE existing.name = seed.name
      AND existing.type = seed.type
);

-- ============================================================
-- End of schema
-- ============================================================
