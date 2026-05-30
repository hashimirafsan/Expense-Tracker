<?php
// ============================================================
// auth/register.php
// ============================================================
session_start();
define('BASE_URL', dirname(__DIR__));

require_once BASE_URL . '/includes/db.php';
require_once BASE_URL . '/includes/functions.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ../pages/dashboard.php');
    exit;
}

$errors = [];
$name   = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']     ?? '');
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm']  ?? '');

    if (empty($name))                                    $errors[] = 'Name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL))      $errors[] = 'Valid email is required.';
    if (strlen($password) < 6)                           $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm)                          $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'That email is already registered.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $ins  = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $ins->execute([$name, $email, $hash]);
            setFlash('success', 'Account created! Please sign in.');
            header('Location: login.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register — Expense Tracker</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">

<div class="auth-container">
    <div class="auth-card">
        <div class="auth-logo">
            <div class="logo-icon">💳</div>
            <span class="logo-text">ExpenseTracker</span>
        </div>

        <h2 class="auth-title">Create your account</h2>
        <p class="auth-subtitle">Start tracking your finances today</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="form-group">
                <label class="form-label" for="name">Full Name</label>
                <input type="text" id="name" name="name"
                       class="form-control"
                       value="<?= e($name) ?>"
                       placeholder="John Doe"
                       required autocomplete="name">
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <input type="email" id="email" name="email"
                       class="form-control"
                       value="<?= e($email) ?>"
                       placeholder="john@example.com"
                       required autocomplete="email">
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-with-icon">
                    <input type="password" id="password" name="password"
                           class="form-control"
                           placeholder="Min. 6 characters"
                           required>
                    <button type="button" class="toggle-password" data-target="password">👁</button>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm">Confirm Password</label>
                <div class="input-with-icon">
                    <input type="password" id="confirm" name="confirm"
                           class="form-control"
                           placeholder="Repeat password"
                           required>
                    <button type="button" class="toggle-password" data-target="confirm">👁</button>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <p class="auth-switch">
            Already have an account? <a href="login.php">Sign in</a>
        </p>
    </div>
</div>

<script src="../assets/js/main.js"></script>
</body>
</html>