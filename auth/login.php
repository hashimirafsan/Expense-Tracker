
<?php
// ============================================================
// auth/login.php — User authentication
// ============================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', dirname(__DIR__));

require_once BASE_URL . '/includes/db.php';
require_once BASE_URL . '/includes/functions.php';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Redirect already authenticated users
$userId = filter_var($_SESSION['user_id'] ?? null, FILTER_VALIDATE_INT);

if ($userId !== false && $userId !== null && $userId > 0) {
    header('Location: ../pages/dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        $error = 'Invalid form submission. Please refresh and try again.';

    } else {

        // Safely collect submitted values
        $emailInput = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';

        $email = is_string($emailInput)
            ? strtolower(trim($emailInput))
            : '';

        if (!is_string($password)) {
            $password = '';
        }

        if ($email === '' || $password === '') {
            $error = 'Please fill in all fields.';

        } elseif (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 150
        ) {
            $error = 'Enter a valid email address.';

        } else {

            $stmt = $pdo->prepare("
                SELECT id, name, email, password
                FROM users
                WHERE email = ?
                LIMIT 1
            ");

            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {

                // Prevent session fixation
                session_regenerate_id(true);

                $_SESSION['user_id'] = (int) $user['id'];
                $_SESSION['user_name'] = $user['name'];

                // Rotate CSRF token
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                header('Location: ../pages/dashboard.php');
                exit;

            } else {
                $error = 'Invalid email or password.';
            }
        }
    }
}

$flash = getFlash();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login — Expense Tracker</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="auth-page">

<div class="auth-container">

    <div class="auth-card">

        <div class="auth-logo">

            <div class="logo-icon">
                <?= appIcon('wallet') ?>
            </div>

            <span class="logo-text">ExpenseTracker</span>

        </div>

        <h2 class="auth-title">Welcome back</h2>
        <p class="auth-subtitle">Sign in to your account</p>

        <?php if ($flash): ?>

            <div class="alert alert-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>

        <?php endif; ?>

        <?php if ($error !== ''): ?>

            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST" novalidate>

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <div class="form-group">

                <label class="form-label" for="email">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="<?= e($email) ?>"
                    placeholder="john@example.com"
                    required
                    autofocus
                    autocomplete="email"
                >

            </div>

            <div class="form-group">

                <label class="form-label" for="password">
                    Password
                </label>

                <div class="input-with-icon">

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Your password"
                        required
                        autocomplete="current-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="password"
                        aria-label="Show password"
                        title="Show password"
                    >
                        <?= appIcon('eye') ?>
                    </button>

                </div>

            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Sign In
            </button>

        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="register.php">Create one</a>
        </p>

    </div>

</div>

<script src="../assets/js/main.js"></script>

</body>
</html>
