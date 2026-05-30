<?php
// ============================================================
// pages/delete_transaction.php — POST-only endpoint
// ============================================================
session_start();
define('BASE_URL', dirname(__DIR__));

require_once BASE_URL . '/includes/db.php';
require_once BASE_URL . '/includes/functions.php';
require_once BASE_URL . '/includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

$id     = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$userId = $_SESSION['user_id'];

if (!$id) {
    setFlash('danger', 'Invalid request.');
    header('Location: dashboard.php');
    exit;
}

// Delete only if it belongs to the logged-in user
$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $userId]);

if ($stmt->rowCount() > 0) {
    setFlash('success', 'Transaction deleted successfully.');
} else {
    setFlash('danger', 'Transaction not found or access denied.');
}

header('Location: dashboard.php');
exit;
