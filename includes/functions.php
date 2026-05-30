<?php
// ============================================================
// includes/functions.php — Reusable helper functions
// ============================================================

/** Format a number as currency */
function formatCurrency(float $amount, string $symbol = '$'): string {
    return $symbol . number_format(abs($amount), 2);
}

/** Sanitize output for HTML */
function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

/** Flash message helpers */
function setFlash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash(): ?array {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/** Fetch summary stats for the current user */
function getSummary(PDO $pdo, int $userId): array {
    $stmt = $pdo->prepare("
        SELECT
            SUM(CASE WHEN type = 'income'  THEN amount ELSE 0 END) AS total_income,
            SUM(CASE WHEN type = 'expense' THEN amount ELSE 0 END) AS total_expenses
        FROM transactions
        WHERE user_id = ?
    ");
    $stmt->execute([$userId]);
    $row = $stmt->fetch();

    $income   = (float)($row['total_income']   ?? 0);
    $expenses = (float)($row['total_expenses'] ?? 0);

    return [
        'income'   => $income,
        'expenses' => $expenses,
        'balance'  => $income - $expenses,
    ];
}

/** Fetch categories grouped by type */
function getCategories(PDO $pdo): array {
    $stmt = $pdo->query("SELECT * FROM categories ORDER BY type, name");
    $all  = $stmt->fetchAll();

    $grouped = ['income' => [], 'expense' => []];
    foreach ($all as $cat) {
        $grouped[$cat['type']][] = $cat;
    }
    return $grouped;
}

/** Fetch transactions with optional filters */
function getTransactions(PDO $pdo, int $userId, array $filters = [], int $limit = 50): array {
    $where  = ['t.user_id = :user_id'];
    $params = [':user_id' => $userId];

    if (!empty($filters['type'])) {
        $where[]          = 't.type = :type';
        $params[':type']  = $filters['type'];
    }
    if (!empty($filters['category'])) {
        $where[]              = 't.category = :category';
        $params[':category']  = $filters['category'];
    }
    if (!empty($filters['date_from'])) {
        $where[]               = 't.date >= :date_from';
        $params[':date_from']  = $filters['date_from'];
    }
    if (!empty($filters['date_to'])) {
        $where[]             = 't.date <= :date_to';
        $params[':date_to']  = $filters['date_to'];
    }

    $sql = "
        SELECT t.*
        FROM   transactions t
        WHERE  " . implode(' AND ', $where) . "
        ORDER  BY t.date DESC, t.created_at DESC
        LIMIT  :limit
    ";

    $stmt = $pdo->prepare($sql);
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll();
}

/** Category icon map (fallback if not in DB) */
function categoryIcon(string $category): string {
    $icons = [
        'Salary'          => '💼', 'Freelance'       => '💻',
        'Business'        => '🏢', 'Investment'       => '📈',
        'Gift'            => '🎁', 'Other Income'     => '💰',
        'Food & Dining'   => '🍔', 'Rent / Housing'   => '🏠',
        'Transport'       => '🚗', 'Shopping'         => '🛍️',
        'Healthcare'      => '🏥', 'Entertainment'    => '🎬',
        'Education'       => '📚', 'Utilities'        => '💡',
        'Subscriptions'   => '📱', 'Other Expense'    => '💸',
    ];
    return $icons[$category] ?? '💳';
}
