
<?php
// ============================================================
// auth/register.php — User registration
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

$errors = [];
$name = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token first
    $submittedToken = $_POST['csrf_token'] ?? '';

    if (
        !is_string($submittedToken) ||
        !hash_equals($_SESSION['csrf_token'], $submittedToken)
    ) {
        $errors[] = 'Invalid form submission. Please refresh and try again.';

    } else {

        // Safely collect submitted values
        $nameInput = $_POST['name'] ?? '';
        $emailInput = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm'] ?? '';

        $name = is_string($nameInput) ? trim($nameInput) : '';
        $email = is_string($emailInput)
            ? strtolower(trim($emailInput))
            : '';

        if (!is_string($password)) {
            $password = '';
        }

        if (!is_string($confirm)) {
            $confirm = '';
        }

        // Validate name
        if ($name === '') {
            $errors[] = 'Name is required.';
        } elseif (strlen($name) > 100) {
            $errors[] = 'Name cannot exceed 100 characters.';
        }

        // Validate email
        if (
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($email) > 150
        ) {
            $errors[] = 'Enter a valid email address.';
        }

        // Validate password
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }

        if ($password !== $confirm) {
            $errors[] = 'Passwords do not match.';
        }

        // Register only when all validation passes
        if (empty($errors)) {

            try {

                $stmt = $pdo->prepare("
                    SELECT id
                    FROM users
                    WHERE email = ?
                    LIMIT 1
                ");

                $stmt->execute([$email]);

                if ($stmt->fetch()) {
                    $errors[] = 'That email is already registered.';

                } else {

                    $hash = password_hash($password, PASSWORD_DEFAULT);

                    $ins = $pdo->prepare("
                        INSERT INTO users (name, email, password)
                        VALUES (?, ?, ?)
                    ");

                    $ins->execute([
                        $name,
                        $email,
                        $hash
                    ]);

                    // Rotate CSRF token after successful registration
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    setFlash('success', 'Account created! Please sign in.');

                    header('Location: login.php');
                    exit;
                }

            } catch (PDOException $e) {

                // Log technical details privately
                error_log('User registration failed: ' . $e->getMessage());

                $errors[] = 'Unable to create your account. Please try again.';
            }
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

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <div class="form-group">

                <label class="form-label" for="name">
                    Full Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control"
                    value="<?= e($name) ?>"
                    placeholder="John Doe"
                    required
                    autocomplete="name"
                    maxlength="100"
                >

            </div>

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
                        placeholder="Min. 8 characters"
                        required
                        autocomplete="new-password"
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

            <div class="form-group">

                <label class="form-label" for="confirm">
                    Confirm Password
                </label>

                <div class="input-with-icon">

                    <input
                        type="password"
                        id="confirm"
                        name="confirm"
                        class="form-control"
                        placeholder="Repeat password"
                        required
                        autocomplete="new-password"
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        data-target="confirm"
                        aria-label="Show password"
                        title="Show password"
                    >
                        <?= appIcon('eye') ?>
                    </button>

                </div>

            </div>

            <button type="submit" class="btn btn-primary btn-block">
                Create Account
            </button>

        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="login.php">Sign in</a>
        </p>

    </div>

</div>

<script src="../assets/js/main.js"></script>

</body>
</html>
