# Expense Tracker

A responsive personal finance management web application built with PHP, MySQL/MariaDB, HTML, CSS, and vanilla JavaScript.

Expense Tracker allows users to manage their income and expenses, organize transactions by category, and monitor their financial activity through a dashboard.

## Features

- **User Authentication:** User registration, login, password hashing, and session management.
- **Transaction Management:** Create, view, edit, and delete income and expense records.
- **Categories:** Predefined income and expense categories.
- **Dashboard:** Overview of account balance, total income, and total expenses.
- **Transaction Filtering:** Filter transactions by type, category, and date range.
- **Responsive Interface:** Desktop sidebar and mobile-friendly navigation.
- **Dark Mode:** Theme switching with saved user preference.
- **Form Validation:** Server-side validation and CSRF protection for relevant form submissions.

## Technology Stack

| Component | Technology |
|---|---|
| Backend | PHP 8.x |
| Database | MySQL / MariaDB |
| Database Access | PDO |
| Frontend | HTML5, CSS3 |
| JavaScript | Vanilla JavaScript (ES6+) |
| Web Server | Apache |
| Local Development | XAMPP |

## Project Structure

```text
Expense-Tracker/
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
├── auth/
│   ├── login.php
│   ├── register.php
│   └── logout.php
├── includes/
│   ├── db.php
│   ├── auth_check.php
│   └── functions.php
├── pages/
│   ├── dashboard.php
│   ├── add_transaction.php
│   ├── edit_transaction.php
│   └── delete_transaction.php
├── schema.sql
├── index.php
├── .gitignore
└── README.md
```

## Installation and Setup

### Requirements

- PHP 8.x
- MySQL or MariaDB
- Apache web server
- XAMPP or an equivalent local development environment

### 1. Clone the Repository

```bash
git clone https://github.com/hashimirafsan/Expense-Tracker.git
```

Move the project folder into your XAMPP `htdocs` directory:

```text
C:\xampp\htdocs\expense-Tracker
```

### 2. Create the Database

1. Start Apache and MySQL from the XAMPP Control Panel.
2. Open phpMyAdmin at `http://localhost/phpmyadmin`.
3. Create a new database named `expense_tracker`.
4. Select the newly created database.
5. Open the Import tab.
6. Import the project's `schema.sql` file.

The schema creates the required tables and inserts the default transaction categories.

### 3. Configure Database Connection

The application uses PDO for database connectivity.

The database configuration supports environment variables:

```text
DB_HOST=localhost
DB_NAME=expense_tracker
DB_USER=root
DB_PASS=
```

For a default XAMPP installation, the application uses the local development defaults.

For production hosting, configure the database credentials using the hosting provider's environment or private configuration settings. Never commit production credentials to GitHub.

### 4. Run the Application

Open the following address in your browser:

```text
http://localhost/expense-Tracker/
```

Register a new account and start managing your transactions.

## Security Measures

The application includes several security-related practices:

- Passwords are hashed using PHP's `password_hash()`.
- Database operations use PDO prepared statements.
- User-submitted output is escaped using HTML escaping.
- CSRF tokens are used for protected form submissions.
- Session IDs are regenerated after successful login.
- Transaction operations check ownership against the authenticated user.
- Logout is handled through a POST request with CSRF validation.
- Database error details are logged rather than displayed to visitors.

These measures reduce common application security risks but do not replace a full production security audit.

## Screenshots

Screenshots of the application will be added here.

- Dashboard
- Add Transaction
- Edit Transaction
- Login
- Registration

## License

License information will be added separately if the project is distributed under an open-source license.
