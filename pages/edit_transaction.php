<?php
// ============================================================
// pages/edit_transaction.php
// ============================================================
session_start();
define('BASE_URL', dirname(__DIR__));

require_once BASE_URL . '/includes/db.php';
require_once BASE_URL . '/includes/functions.php';
require_once BASE_URL . '/includes/auth_check.php';

$userId   = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$errors   = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT)
   ?? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    setFlash('danger', 'Invalid transaction.');
    header('Location: dashboard.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM transactions WHERE id = ? AND user_id = ?");
$stmt->execute([$id, $userId]);
$tx = $stmt->fetch();

if (!$tx) {
    setFlash('danger', 'Transaction not found.');
    header('Location: dashboard.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'type'        => $_POST['type']             ?? $tx['type'],
        'category'    => trim($_POST['category']    ?? ''),
        'amount'      => trim($_POST['amount']      ?? ''),
        'date'        => trim($_POST['date']        ?? ''),
        'description' => trim($_POST['description'] ?? ''),
    ];

    if (!in_array($data['type'], ['income', 'expense']))       $errors[] = 'Invalid type.';
    if (empty($data['category']))                              $errors[] = 'Category is required.';
    if (!is_numeric($data['amount']) || $data['amount'] <= 0) $errors[] = 'Enter a valid amount.';
    if (empty($data['date']))                                  $errors[] = 'Date is required.';

    if (empty($errors)) {
        $upd = $pdo->prepare("
            UPDATE transactions
            SET type=?, category=?, amount=?, date=?, description=?
            WHERE id=? AND user_id=?
        ");
        $upd->execute([
            $data['type'],
            $data['category'],
            (float)$data['amount'],
            $data['date'],
            $data['description'] ?: null,
            $id,
            $userId,
        ]);
        setFlash('success', 'Transaction updated successfully! ✅');
        header('Location: dashboard.php');
        exit;
    }

    $tx = array_merge($tx, $data);
}

$categories = getCategories($pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Transaction — Expense Tracker</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
<link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<!-- Sidebar overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo-icon">💳</div>
        <span class="logo-text">ExpenseTracker</span>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-link">
            <span class="nav-icon">📊</span>
            <span class="nav-label">Dashboard</span>
        </a>
        <a href="add_transaction.php" class="nav-link">
            <span class="nav-icon">➕</span>
            <span class="nav-label">Add Transaction</span>
        </a>
    </nav>

    <!-- Dark mode toggle -->
    <div class="sidebar-theme">
        <button class="theme-toggle-btn" id="themeToggle" type="button">
            <span class="theme-icon">🌙</span>
            <span class="theme-label">Dark Mode</span>
            <div class="toggle-track">
                <div class="toggle-thumb"></div>
            </div>
        </button>
    </div>

    <div class="sidebar-footer">
        <div class="user-info">
            <div class="user-avatar"><?= strtoupper(substr($userName, 0, 1)) ?></div>
            <div class="user-details">
                <span class="user-name"><?= e($userName) ?></span>
                <a href="../auth/logout.php" class="logout-link">Sign out</a>
            </div>
        </div>
    </div>
</aside>

<header class="topbar">
    <button class="sidebar-toggle" id="sidebarToggle">☰</button>
    <div class="topbar-logo">
        <div class="logo-icon small">💳</div>
        <span>ExpenseTracker</span>
    </div>
    <div class="topbar-actions">
        <button class="topbar-theme-btn" type="button" title="Toggle theme">🌙</button>
        <a href="../auth/logout.php" class="topbar-logout">Sign out</a>
    </div>
</header>

<main class="main-content">
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Transaction</h1>
            <p class="page-subtitle">Update your transaction details</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline">← Back</a>
    </div>

    <div class="form-card">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="POST">
            <input type="hidden" name="id" value="<?= (int)$id ?>">

            <div class="form-group">
                <label class="form-label">Transaction Type</label>
                <div class="type-toggle">
                    <label class="type-option">
                        <input type="radio" name="type" value="expense"
                               <?= $tx['type'] === 'expense' ? 'checked' : '' ?>>
                        <span class="type-btn type-expense">📉 Expense</span>
                    </label>
                    <label class="type-option">
                        <input type="radio" name="type" value="income"
                               <?= $tx['type'] === 'income' ? 'checked' : '' ?>>
                        <span class="type-btn type-income">📈 Income</span>
                    </label>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="category">Category</label>
                    <select name="category" id="category" class="form-control" required>
                        <option value="">Select a category</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="amount">Amount ($)</label>
                    <input type="number" id="amount" name="amount"
                           class="form-control"
                           value="<?= e($tx['amount']) ?>"
                           step="0.01" min="0.01" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="date">Date</label>
                    <input type="date" id="date" name="date"
                           class="form-control"
                           value="<?= e($tx['date']) ?>" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="description">
                        Description <span class="text-muted">(optional)</span>
                    </label>
                    <input type="text" id="description" name="description"
                           class="form-control"
                           value="<?= e($tx['description'] ?? '') ?>"
                           placeholder="e.g. Monthly rent…"
                           maxlength="255">
                </div>
            </div>

            <div class="form-actions">
                <a href="dashboard.php" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Transaction</button>
            </div>
        </form>
    </div>
</main>

<script>
const CATEGORIES        = <?= json_encode($categories) ?>;
const SELECTED_TYPE     = "<?= e($tx['type']) ?>";
const SELECTED_CATEGORY = "<?= e($tx['category']) ?>";
</script>
<script src="../assets/js/main.js"></script>
</body>
</html>