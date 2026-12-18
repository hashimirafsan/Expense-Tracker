
<?php
// ============================================================
// index.php — Application entry point
// ============================================================

// Start session if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validate logged-in user ID
$userId = filter_var(
    $_SESSION['user_id'] ?? null,
    FILTER_VALIDATE_INT
);

// Redirect based on authentication status
if ($userId !== false && $userId !== null && $userId > 0) {
    header('Location: pages/dashboard.php');
    exit;
}

// Invalid or missing session: redirect to login
unset($_SESSION['user_id'], $_SESSION['user_name']);

header('Location: auth/login.php');
exit;
