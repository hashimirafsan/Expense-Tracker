
<?php
// ============================================================
// pages/dashboard.php
// ============================================================

session_start();
define('BASE_URL', dirname(__DIR__));

require_once BASE_URL . '/includes/db.php';
require_once BASE_URL . '/includes/functions.php';
require_once BASE_URL . '/includes/auth_check.php';

$userId   = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];

// Generate CSRF token if one does not exist
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Summary totals
$summary = getSummary($pdo, $userId);

// Filters from GET
$filters = [
    'type'      => $_GET['type']      ?? '',
    'category'  => $_GET['category']  ?? '',
    'date_from' => $_GET['date_from'] ?? '',
    'date_to'   => $_GET['date_to']   ?? '',
];

$transactions = getTransactions($pdo, $userId, $filters, 100);
$flash = getFlash();

// Distinct categories this user has used
$catStmt = $pdo->prepare(
    "SELECT DISTINCT category FROM transactions
     WHERE user_id = ?
     ORDER BY category"
);

$catStmt->execute([$userId]);
$usedCategories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard — Expense Tracker</title>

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
        // Use default light theme.
    }
})();
</script>

</head>

<body>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- ====== SIDEBAR ====== -->
<aside class="sidebar" id="sidebar">

    <div class="sidebar-header">
        <div class="logo-icon">
            <?= appIcon('wallet') ?>
        </div>

        <span class="logo-text">ExpenseTracker</span>
    </div>

    <nav class="sidebar-nav">

        <a href="dashboard.php" class="nav-link active">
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

    <!-- Sidebar footer -->
    <div class="sidebar-footer">

        <div class="user-info">

            <div class="user-avatar">
                <?= e(strtoupper(substr($userName, 0, 1))) ?>
            </div>

            <div class="user-details">

                <span class="user-name">
                    <?= e($userName) ?>
                </span>

                <form action="../auth/logout.php" method="POST" style="display:inline;">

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

<!-- ====== MOBILE TOPBAR ====== -->
<header class="topbar">

    <button
        class="sidebar-toggle"
        id="sidebarToggle"
        type="button"
        aria-label="Open navigation"
    >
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

        <form action="../auth/logout.php" method="POST" style="display:inline;">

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

<!-- ====== MAIN CONTENT ====== -->
<main class="main-content">

    <!-- Page Header -->
    <div class="page-header">

        <div>
            <h1 class="page-title">Dashboard</h1>

            <p class="page-subtitle">
                Welcome back, <?= e($userName) ?>
            </p>
        </div>

        <a href="add_transaction.php" class="btn btn-primary">
            <?= appIcon('plus') ?>
            Add Transaction
        </a>

    </div>

    <!-- Flash Message -->
    <?php if ($flash): ?>

        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible">

            <?= e($flash['message']) ?>

            <button
                class="alert-close"
                type="button"
                onclick="this.parentElement.remove()"
                aria-label="Close message"
            >
                ×
            </button>

        </div>

    <?php endif; ?>

    <!-- Summary Cards -->
    <div class="summary-grid">

        <div class="summary-card balance">

            <div class="summary-icon">
                <?= appIcon('circle-dollar') ?>
            </div>

            <div class="summary-body">

                <p class="summary-label">Total Balance</p>

                <h2 class="summary-amount <?= $summary['balance'] >= 0 ? 'positive' : 'negative' ?>">

                    <?= $summary['balance'] >= 0 ? '+' : '' ?><?= formatCurrency((float)$summary['balance']) ?>

                </h2>

            </div>

        </div>

        <div class="summary-card income">

            <div class="summary-icon">
                <?= appIcon('trending-up') ?>
            </div>

            <div class="summary-body">

                <p class="summary-label">Total Income</p>

                <h2 class="summary-amount positive">
                    +<?= formatCurrency((float)$summary['income']) ?>
                </h2>

            </div>

        </div>

        <div class="summary-card expense">

            <div class="summary-icon">
                <?= appIcon('trending-down') ?>
            </div>

            <div class="summary-body">

                <p class="summary-label">Total Expenses</p>

                <h2 class="summary-amount negative">
                    -<?= formatCurrency((float)$summary['expenses']) ?>
                </h2>

            </div>

        </div>

    </div>

    <!-- Filter Card -->
    <div class="card filter-card">

        <div class="card-header">

            <h3 class="card-title">
                <?= appIcon('search') ?>
                Filter Transactions
            </h3>

            <?php if (array_filter($filters)): ?>

                <a href="dashboard.php" class="btn btn-sm btn-outline">
                    Clear Filters
                </a>

            <?php endif; ?>

        </div>

        <form method="GET" class="filter-form">

            <div class="filter-group">

                <label class="form-label">Type</label>

                <select name="type" class="form-control">

                    <option value="">All Types</option>

                    <option value="income" <?= $filters['type'] === 'income' ? 'selected' : '' ?>>
                        Income
                    </option>

                    <option value="expense" <?= $filters['type'] === 'expense' ? 'selected' : '' ?>>
                        Expense
                    </option>

                </select>

            </div>

            <div class="filter-group">

                <label class="form-label">Category</label>

                <select name="category" class="form-control">

                    <option value="">All Categories</option>

                    <?php foreach ($usedCategories as $cat): ?>

                        <option
                            value="<?= e($cat) ?>"
                            <?= $filters['category'] === $cat ? 'selected' : '' ?>
                        >
                            <?= e($cat) ?>
                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

            <div class="filter-group">

                <label class="form-label">From Date</label>

                <input
                    type="date"
                    name="date_from"
                    class="form-control"
                    value="<?= e($filters['date_from']) ?>"
                >

            </div>

            <div class="filter-group">

                <label class="form-label">To Date</label>

                <input
                    type="date"
                    name="date_to"
                    class="form-control"
                    value="<?= e($filters['date_to']) ?>"
                >

            </div>

            <div class="filter-group filter-action">

                <button type="submit" class="btn btn-primary">
                    <?= appIcon('search') ?>
                    Apply
                </button>

            </div>

        </form>

    </div>

    <!-- Transactions -->
    <div class="card">

        <div class="card-header">

            <h3 class="card-title">

                <?= appIcon('receipt') ?>

                Transactions

                <span class="badge">
                    <?= count($transactions) ?>
                </span>

            </h3>

        </div>

        <?php if (empty($transactions)): ?>

            <div class="empty-state">

                <div class="empty-icon">
                    <?= appIcon('file-text') ?>
                </div>

                <h3>No transactions yet</h3>

                <p>Start by adding your first income or expense.</p>

                <a href="add_transaction.php" class="btn btn-primary">
                    <?= appIcon('plus') ?>
                    Add Transaction
                </a>

            </div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="data-table">

                    <thead>

                        <tr>
                            <th>Date</th>
                            <th>Category</th>
                            <th>Description</th>
                            <th>Type</th>
                            <th class="text-right">Amount</th>
                            <th class="text-center">Actions</th>
                        </tr>

                    </thead>

                    <tbody>

                        <?php foreach ($transactions as $tx): ?>

                            <tr>

                                <td class="date-cell">
                                    <?= date('M d, Y', strtotime($tx['date'])) ?>
                                </td>

                                <td>

                                    <span class="category-badge">
                                        <?= categoryIcon($tx['category']) ?>
                                        <?= e($tx['category']) ?>
                                    </span>

                                </td>

                                <td class="desc-cell">

                                    <?= $tx['description']
                                        ? e($tx['description'])
                                        : '<span class="text-muted">—</span>' ?>

                                </td>

                                <td>

                                    <span class="type-badge type-<?= e($tx['type']) ?>">
                                        <?= e(ucfirst($tx['type'])) ?>
                                    </span>

                                </td>

                                <td class="text-right amount-cell <?= $tx['type'] === 'income' ? 'positive' : 'negative' ?>">

                                    <?= $tx['type'] === 'income' ? '+' : '-' ?><?= formatCurrency((float)$tx['amount']) ?>

                                </td>

                                <td class="text-center actions-cell">

                                    <a
                                        href="edit_transaction.php?id=<?= (int)$tx['id'] ?>"
                                        class="action-btn"
                                        title="Edit"
                                        aria-label="Edit transaction"
                                    >
                                        <?= appIcon('pencil') ?>
                                    </a>

                                    <button
                                        type="button"
                                        class="action-btn delete-btn"
                                        data-id="<?= (int)$tx['id'] ?>"
                                        data-amount="<?= e(formatCurrency((float)$tx['amount'])) ?>"
                                        title="Delete"
                                        aria-label="Delete transaction"
                                    >
                                        <?= appIcon('trash') ?>
                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

</main>

<!-- Delete Confirmation Modal -->
<div class="modal-overlay" id="deleteModal">

    <div class="modal">

        <div class="modal-icon">
            <?= appIcon('trash') ?>
        </div>

        <h3 class="modal-title">
            Delete Transaction?
        </h3>

        <p class="modal-body">

            Are you sure you want to delete this

            <strong id="deleteAmount"></strong>

            transaction?

            This cannot be undone.

        </p>

        <div class="modal-actions">

            <button
                class="btn btn-outline"
                id="cancelDelete"
                type="button"
            >
                Cancel
            </button>

            <form
                method="POST"
                action="delete_transaction.php"
                style="display:inline"
            >

                <input
                    type="hidden"
                    name="id"
                    id="deleteId"
                >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e($_SESSION['csrf_token']) ?>"
                >

                <button type="submit" class="btn btn-danger">
                    <?= appIcon('trash') ?>
                    Delete
                </button>

            </form>

        </div>

    </div>

</div>

<div class="overlay-bg" id="overlayBg"></div>

<script src="../assets/js/main.js"></script>

</body>
</html>
