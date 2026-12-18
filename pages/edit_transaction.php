
<?php
// ============================================================
// pages/edit_transaction.php — Edit an existing transaction
// ============================================================

// Start session if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', dirname(__DIR__));

require_once BASE_URL . '/includes/db.php';
require_once BASE_URL . '/includes/functions.php';
require_once BASE_URL . '/includes/auth_check.php';

$userId   = (int) $_SESSION['user_id'];
$userName = $_SESSION['user_name'] ?? 'User';
$errors   = [];

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get transaction ID
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === null) {
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
}

if ($id === false || $id === null || $id <= 0) {
    setFlash('danger', 'Invalid transaction.');
    header('Location: dashboard.php');
    exit;
}

// Fetch transaction belonging to the logged-in user
$stmt = $pdo->prepare("
    SELECT *
    FROM transactions
    WHERE id = ? AND user_id = ?
");

$stmt->execute([$id, $userId]);
$tx = $stmt->fetch();

if (!$tx) {
    setFlash('danger', 'Transaction not found.');
    header('Location: dashboard.php');
    exit;
}

// Default form data
$data = [
    'type'        => $tx['type'],
    'category'    => $tx['category'],
    'amount'      => $tx['amount'],
    'date'        => $tx['date'],
    'description' => $tx['description'] ?? ''
];

// Handle update request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Verify CSRF token
    if (
        !isset($_POST['csrf_token']) ||
        !is_string($_POST['csrf_token']) ||
        !isset($_SESSION['csrf_token']) ||
        !is_string($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
    ) {
        http_response_code(403);
        exit('Invalid request. Please refresh the page and try again.');
    }

    // Collect submitted values safely
    $data = [
        'type' => isset($_POST['type']) && is_string($_POST['type'])
            ? $_POST['type']
            : '',

        'category' => isset($_POST['category']) && is_string($_POST['category'])
            ? trim($_POST['category'])
            : '',

        'amount' => isset($_POST['amount']) && is_string($_POST['amount'])
            ? trim($_POST['amount'])
            : '',

        'date' => isset($_POST['date']) && is_string($_POST['date'])
            ? trim($_POST['date'])
            : '',

        'description' => isset($_POST['description']) && is_string($_POST['description'])
            ? trim($_POST['description'])
            : '',
    ];

    // Validate transaction type
    if (!in_array($data['type'], ['income', 'expense'], true)) {
        $errors[] = 'Invalid transaction type.';
    }

    // Validate category and match it with transaction type
    if ($data['category'] === '') {
        $errors[] = 'Category is required.';
    } elseif (in_array($data['type'], ['income', 'expense'], true)) {

        $categoryStmt = $pdo->prepare("
            SELECT id
            FROM categories
            WHERE name = ? AND type = ?
            LIMIT 1
        ");

        $categoryStmt->execute([
            $data['category'],
            $data['type']
        ]);

        if (!$categoryStmt->fetch()) {
            $errors[] = 'The selected category does not match the transaction type.';
        }
    }

    // Validate amount
    // Database column: DECIMAL(12,2)
    // Maximum: 9999999999.99
    if (
        !preg_match('/^\d{1,10}(\.\d{1,2})?$/', $data['amount']) ||
        (float) $data['amount'] <= 0
    ) {
        $errors[] = 'Enter a valid positive amount with up to 2 decimal places.';
    }

    // Validate date
    $dateObject = DateTime::createFromFormat('!Y-m-d', $data['date']);

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $data['date']
    ) {
        $errors[] = 'Enter a valid date.';
    }

    // Validate description length
    if (strlen($data['description']) > 255) {
        $errors[] = 'Description cannot exceed 255 characters.';
    }

    // Update transaction if validation passes
    if (empty($errors)) {

        try {
            $upd = $pdo->prepare("
                UPDATE transactions
                SET
                    type = ?,
                    category = ?,
                    amount = ?,
                    date = ?,
                    description = ?
                WHERE id = ? AND user_id = ?
            ");

            $upd->execute([
                $data['type'],
                $data['category'],
                $data['amount'],
                $data['date'],
                $data['description'] !== '' ? $data['description'] : null,
                $id,
                $userId
            ]);

            // Rotate CSRF token after successful update
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            setFlash('success', 'Transaction updated successfully.');

            header('Location: dashboard.php');
            exit;

        } catch (PDOException $e) {

            // Log technical details privately
            error_log('Transaction update failed: ' . $e->getMessage());

            $errors[] = 'Unable to update the transaction. Please try again.';
        }
    }

    // Preserve submitted values when validation fails
    $tx = array_merge($tx, $data);
}

// Load categories
$categories = getCategories($pdo);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Transaction — Expense Tracker</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="../assets/css/style.css">

    <script>
    (function () {
        try {
            const savedTheme = localStorage.getItem('theme');

            if (savedTheme === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        } catch (error) {
            // Use the default light theme if storage is unavailable.
        }
    })();
    </script>

</head>

<body>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- Sidebar -->
<aside class="sidebar" id="sidebar">

    <div class="sidebar-header">

        <div class="logo-icon">
            <?= appIcon('wallet') ?>
        </div>

        <span class="logo-text">ExpenseTracker</span>

    </div>

    <nav class="sidebar-nav">

        <a href="dashboard.php" class="nav-link">

            <span class="nav-icon">
                <?= appIcon('dashboard') ?>
            </span>

            <span class="nav-label">Dashboard</span>

        </a>

        <a href="add_transaction.php" class="nav-link">

            <span class="nav-icon">
                <?= appIcon('plus') ?>
            </span>

            <span class="nav-label">Add Transaction</span>

        </a>

    </nav>

    <!-- Dark mode toggle -->
    <div class="sidebar-theme">

        <button class="theme-toggle-btn" id="themeToggle" type="button">

            <span class="theme-icon">
                <?= appIcon('moon') ?>
            </span>

            <span class="theme-label">Dark Mode</span>

            <div class="toggle-track">
                <div class="toggle-thumb"></div>
            </div>

        </button>

    </div>

    <div class="sidebar-footer">

        <div class="user-info">

            <div class="user-avatar">
                <?= e(strtoupper(substr($userName, 0, 1))) ?>
            </div>

            <div class="user-details">

                <span class="user-name">
                    <?= e($userName) ?>
                </span>

                <form action="../auth/logout.php" method="POST" style="display: inline;">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e($_SESSION['csrf_token']) ?>"
                    >

                    <button type="submit" class="logout-link">
                        Sign out
                    </button>

                </form>

            </div>

        </div>

    </div>

</aside>

<!-- Mobile Topbar -->
<header class="topbar">

    <button class="sidebar-toggle" id="sidebarToggle" type="button" aria-label="Open menu">
        <?= appIcon('menu') ?>
    </button>

    <div class="topbar-logo">

        <div class="logo-icon small">
            <?= appIcon('wallet') ?>
        </div>

        <span>ExpenseTracker</span>

    </div>

    <div class="topbar-actions">

        <button
            class="topbar-theme-btn"
            type="button"
            title="Toggle theme"
            aria-label="Toggle theme"
        >
            <?= appIcon('moon') ?>
        </button>

        <form action="../auth/logout.php" method="POST" style="display: inline;">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <button type="submit" class="topbar-logout">
                Sign out
            </button>

        </form>

    </div>

</header>

<main class="main-content">

    <div class="page-header">

        <div>
            <h1 class="page-title">Edit Transaction</h1>
            <p class="page-subtitle">Update your transaction details</p>
        </div>

        <a href="dashboard.php" class="btn btn-outline">
            <?= appIcon('arrow-left') ?>
            Back
        </a>

    </div>

    <div class="form-card">

        <?php if (!empty($errors)): ?>

            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>

        <?php endif; ?>

        <form method="POST">

            <!-- CSRF protection -->
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e($_SESSION['csrf_token']) ?>"
            >

            <input
                type="hidden"
                name="id"
                value="<?= (int) $id ?>"
            >

            <div class="form-group">

                <label class="form-label">
                    Transaction Type
                </label>

                <div class="type-toggle">

                    <label class="type-option">

                        <input
                            type="radio"
                            name="type"
                            value="expense"
                            <?= $tx['type'] === 'expense' ? 'checked' : '' ?>
                        >

                        <span class="type-btn type-expense">

                            <?= appIcon('trending-down') ?>

                            Expense

                        </span>

                    </label>

                    <label class="type-option">

                        <input
                            type="radio"
                            name="type"
                            value="income"
                            <?= $tx['type'] === 'income' ? 'checked' : '' ?>
                        >

                        <span class="type-btn type-income">

                            <?= appIcon('trending-up') ?>

                            Income

                        </span>

                    </label>

                </div>

            </div>

            <div class="form-row">

                <div class="form-group">

                    <label class="form-label" for="category">
                        Category
                    </label>

                    <select
                        name="category"
                        id="category"
                        class="form-control"
                        required
                    >

                        <option value="">Select a category</option>

                    </select>

                </div>

                <div class="form-group">

                    <label class="form-label" for="amount">
                        Amount ($)
                    </label>

                    <input
                        type="number"
                        id="amount"
                        name="amount"
                        class="form-control"
                        value="<?= e($tx['amount']) ?>"
                        step="0.01"
                        min="0.01"
                        required
                    >

                </div>

            </div>

            <div class="form-row">

                <div class="form-group">

                    <label class="form-label" for="date">
                        Date
                    </label>

                    <input
                        type="date"
                        id="date"
                        name="date"
                        class="form-control"
                        value="<?= e($tx['date']) ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label class="form-label" for="description">
                        Description
                        <span class="text-muted">(optional)</span>
                    </label>

                    <input
                        type="text"
                        id="description"
                        name="description"
                        class="form-control"
                        value="<?= e($tx['description'] ?? '') ?>"
                        placeholder="e.g. Monthly rent…"
                        maxlength="255"
                    >

                </div>

            </div>

            <div class="form-actions">

                <a href="dashboard.php" class="btn btn-outline">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Transaction
                </button>

            </div>

        </form>

    </div>

</main>

<script>
const CATEGORIES = <?= json_encode(
    $categories,
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?>;

const SELECTED_TYPE = <?= json_encode(
    $tx['type'],
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?>;

const SELECTED_CATEGORY = <?= json_encode(
    $tx['category'],
    JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
) ?>;
</script>

<script src="../assets/js/main.js"></script>

</body>
</html>
