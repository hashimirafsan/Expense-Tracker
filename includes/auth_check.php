
<?php
// ============================================================
// includes/auth_check.php — Protect authenticated pages
// ============================================================

// Start session if it has not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Validate logged-in user ID
$userId = filter_var(
    $_SESSION['user_id'] ?? null,
    FILTER_VALIDATE_INT
);

// Redirect guests or invalid sessions to login
if ($userId === false || $userId === null || $userId <= 0) {

    // Clear invalid session data
    unset($_SESSION['user_id'], $_SESSION['user_name']);

    header('Location: ' . BASE_URL . '/auth/login.php');
    exit;
}
