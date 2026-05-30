# 💳 ExpenseTracker

A clean, modern, full-stack personal finance tracker built with **PHP**, **MySQL**, **HTML**, **CSS**, and **vanilla JavaScript** — no frameworks required.

![PHP](https://img.shields.io/badge/PHP-8.x-blue)
![MySQL](https://img.shields.io/badge/MySQL-8.x-orange)
![License](https://img.shields.io/badge/license-MIT-green)

---

## ✨ Features

- 🔐 **User auth** — Registration, login, session-based authentication
- ➕ **CRUD transactions** — Add, edit, delete income & expense records
- 🏷️ **Categories** — Pre-seeded income/expense categories with emoji icons
- 📊 **Dashboard** — Balance, total income, total expenses at a glance
- 🔍 **Filters** — Filter by type, category, and date range
- 📱 **Responsive** — Clean sidebar layout on desktop, mobile-friendly topbar
- 🎨 **Modern UI** — SaaS-style cards, soft shadows, smooth transitions

---

## 🗂️ Project Structure

```
expense-tracker/
├── assets/
│   ├── css/
│   │   └── style.css          # All styles — CSS variables, layout, components
│   └── js/
│       └── main.js            # Sidebar toggle, modals, category dropdowns
├── auth/
│   ├── login.php              # Login form + session creation
│   ├── register.php           # Registration form + password hashing
│   └── logout.php             # Session destroy + redirect
├── includes/
│   ├── db.php                 # PDO connection
│   ├── auth_check.php         # Guard — redirects unauthenticated users
│   └── functions.php          # Helpers: getSummary, getTransactions, flash, etc.
├── pages/
│   ├── dashboard.php          # Main dashboard: summary cards + transactions table
│   ├── add_transaction.php    # Add income/expense form
│   ├── edit_transaction.php   # Edit existing transaction
│   └── delete_transaction.php # POST handler for deletes
├── schema.sql                 # Database schema + seed data
├── index.php                  # Entry point — redirects to login or dashboard
└── README.md
```

---

## 🚀 Quick Start (XAMPP)

### 1. Clone / Download

```bash
git clone https://github.com/yourusername/expense-tracker.git
# Place the folder in: C:\xampp\htdocs\expense-tracker
```

### 2. Import the Database

1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **Import** tab
3. Choose `schema.sql` → Click **Go**

### 3. Configure DB Credentials

Open `includes/db.php` and update if needed:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'expense_tracker');
define('DB_USER', 'root');
define('DB_PASS', '');   // set your MySQL password
```

### 4. Open in Browser

```
http://localhost/expense-tracker/
```

You'll be redirected to the login page. Register a new account and start tracking!

---

## 🛠️ Tech Stack

| Layer      | Technology              |
|------------|-------------------------|
| Backend    | PHP 8.x (PDO)           |
| Database   | MySQL 8.x               |
| Frontend   | HTML5, CSS3 (Variables) |
| JavaScript | Vanilla ES6+            |
| Server     | Apache via XAMPP        |

---

## 🔒 Security Notes

- Passwords hashed with `password_hash()` (bcrypt)
- All DB queries use **prepared statements** (PDO) — no SQL injection
- Output escaped with `htmlspecialchars()` — no XSS
- Delete endpoint requires **POST** method
- Session regenerated on login

---

## 📸 Screenshots

> Dashboard — summary cards, filter panel, transactions table  
> Add Transaction — type toggle, dynamic category dropdown  
> Login / Register — clean card layout with validation

---

## 📄 License

MIT — free to use, modify, and distribute.
