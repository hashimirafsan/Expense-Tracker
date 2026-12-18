```php
<?php
// ============================================================
// pages/delete_transaction.php — Secure POST-only endpoint
// ============================================================

// Start session if it has not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', dirname(__DIR__));

// Load required files
require_once BASE_URL . '/includes/db.php';
require_once BASE_URL . '/includes/functions.php';
require_once BASE_URL . '/includes/auth_check.php';

// Allow POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

// Verify CSRF token
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !is_string($_POST['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    http_response_code(403);
    exit('Invalid request. Please refresh the page and try again.');
}

// Validate transaction ID
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    setFlash('danger', 'Invalid transaction request.');
    header('Location: dashboard.php');
    exit;
}

// Get logged-in user's ID
$userId = (int) $_SESSION['user_id'];

try {
    // Delete only the transaction belonging to this user
    $stmt = $pdo->prepare("
        DELETE FROM transactions
        WHERE id = :id AND user_id = :user_id
    ");

    $stmt->execute([
        ':id' => $id,
        ':user_id' => $userId
    ]);

    if ($stmt->rowCount() > 0) {
        setFlash('success', 'Transaction deleted successfully.');

        // Rotate CSRF token after successful deletion
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } else {
        setFlash('danger', 'Transaction not found or access denied.');
    }

} catch (PDOException $e) {
    // Log technical details privately
    error_log('Transaction deletion failed: ' . $e->getMessage());

    setFlash('danger', 'Unable to delete the transaction. Please try again.');
}

// Return to dashboard
header('Location: dashboard.php');
exit;
```