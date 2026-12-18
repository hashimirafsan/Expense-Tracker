
<?php
// ============================================================
// includes/functions.php — Reusable helper functions
// ============================================================

/** Format a number as currency */
function formatCurrency(float $amount, string $symbol = '$'): string {
    return $symbol . number_format($amount, 2);
}

/** Sanitize output for HTML */
function e(string $str): string {
    return htmlspecialchars(
        $str,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/** Render a consistent, lightweight SVG icon */
function appIcon(string $name, string $class = 'ui-icon'): string {

    // All SVG markup is fixed and trusted.
    // No user-provided content is inserted into the SVG.
    $icons = [

        'wallet' =>
            '<rect x="3" y="6" width="18" height="15" rx="2"/>
             <path d="M3 8V5a2 2 0 0 1 2-2h14"/>
             <path d="M17 14h.01"/>
             <path d="M21 11h-5a3 3 0 0 0 0 6h5"/>',

        'dashboard' =>
            '<rect x="3" y="3" width="7" height="7" rx="1"/>
             <rect x="14" y="3" width="7" height="7" rx="1"/>
             <rect x="14" y="14" width="7" height="7" rx="1"/>
             <rect x="3" y="14" width="7" height="7" rx="1"/>',

        'plus' =>
            '<path d="M12 5v14"/>
             <path d="M5 12h14"/>',

        'moon' =>
            '<path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>',

        'sun' =>
            '<circle cx="12" cy="12" r="4"/>
             <path d="M12 2v2"/>
             <path d="M12 20v2"/>
             <path d="m4.93 4.93 1.42 1.42"/>
             <path d="m17.65 17.65 1.42 1.42"/>
             <path d="M2 12h2"/>
             <path d="M20 12h2"/>
             <path d="m6.35 17.65-1.42 1.42"/>
             <path d="m19.07 4.93-1.42 1.42"/>',

        'menu' =>
            '<path d="M4 6h16"/>
             <path d="M4 12h16"/>
             <path d="M4 18h16"/>',

        'arrow-left' =>
            '<path d="m12 19-7-7 7-7"/>
             <path d="M19 12H5"/>',

        'trending-up' =>
            '<path d="m22 7-8.5 8.5-5-5L2 17"/>
             <path d="M16 7h6v6"/>',

        'trending-down' =>
            '<path d="m22 17-8.5-8.5-5 5L2 7"/>
             <path d="M16 17h6v-6"/>',

        'search' =>
            '<circle cx="11" cy="11" r="8"/>
             <path d="m21 21-4.35-4.35"/>',

        'receipt' =>
            '<path d="M4 2v20l4-2 4 2 4-2 4 2V2l-4 2-4-2-4 2-4-2Z"/>
             <path d="M8 9h8"/>
             <path d="M8 13h8"/>',

        'file-text' =>
            '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
             <path d="M14 2v6h6"/>
             <path d="M8 13h8"/>
             <path d="M8 17h8"/>',

        'pencil' =>
            '<path d="m16 4 4 4"/>
             <path d="M4 20l4.5-1 11-11a2.83 2.83 0 0 0-4-4l-11 11L4 20Z"/>',

        'trash' =>
            '<path d="M3 6h18"/>
             <path d="M8 6V4h8v2"/>
             <path d="m19 6-1 14H6L5 6"/>
             <path d="M10 11v5"/>
             <path d="M14 11v5"/>',

        'eye' =>
            '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
             <circle cx="12" cy="12" r="3"/>',

        'eye-off' =>
            '<path d="m3 3 18 18"/>
             <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
             <path d="M9.9 5.2A11 11 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3 3.8"/>
             <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.1 0 2.1-.2 3-.5"/>',

        'circle-dollar' =>
            '<circle cx="12" cy="12" r="10"/>
             <path d="M16 8.5c-.7-.8-1.8-1.2-3-1.2-1.7 0-3 .9-3 2.2s1.1 2 3 2.5 3 1.2 3 2.5-1.3 2.2-3 2.2c-1.2 0-2.3-.4-3-1.2"/>
             <path d="M12 5v14"/>',

        'briefcase' =>
            '<rect x="3" y="7" width="18" height="14" rx="2"/>
             <path d="M8 7V4h8v3"/>
             <path d="M3 12h18"/>
             <path d="M10 12v2h4v-2"/>',

        'laptop' =>
            '<rect x="4" y="4" width="16" height="12" rx="2"/>
             <path d="M2 20h20"/>
             <path d="M8 20l1-4h6l1 4"/>',

        'building' =>
            '<rect x="4" y="3" width="16" height="18" rx="1"/>
             <path d="M9 7h1"/>
             <path d="M14 7h1"/>
             <path d="M9 11h1"/>
             <path d="M14 11h1"/>
             <path d="M9 15h1"/>
             <path d="M14 15h1"/>
             <path d="M10 21v-3h4v3"/>',

        'gift' =>
            '<rect x="3" y="8" width="18" height="13" rx="1"/>
             <path d="M12 8v13"/>
             <path d="M3 12h18"/>
             <path d="M12 8H7.5a2.5 2.5 0 1 1 2.5-2.5V8Z"/>
             <path d="M12 8h4.5A2.5 2.5 0 1 0 14 5.5V8Z"/>',

        'chart' =>
            '<path d="M3 3v18h18"/>
             <path d="m7 14 4-4 4 4 6-7"/>',

        'utensils' =>
            '<path d="M3 2v7a3 3 0 0 0 6 0V2"/>
             <path d="M6 2v20"/>
             <path d="M18 2v20"/>
             <path d="M18 2a4 4 0 0 0-4 4v5h4"/>',

        'house' =>
            '<path d="m3 10 9-7 9 7"/>
             <path d="M5 9v12h14V9"/>
             <path d="M9 21v-7h6v7"/>',

        'car' =>
            '<path d="m5 11 1.5-5h11L19 11"/>
             <path d="M3 11h18v7H3z"/>
             <path d="M6 18v2"/>
             <path d="M18 18v2"/>
             <circle cx="7.5" cy="14.5" r=".5"/>
             <circle cx="16.5" cy="14.5" r=".5"/>',

        'shopping-bag' =>
            '<path d="M5 8h14l1 13H4L5 8Z"/>
             <path d="M9 8a3 3 0 0 1 6 0"/>',

        'heart-pulse' =>
            '<path d="M20.8 8.5c0 5.5-8.8 11-8.8 11s-8.8-5.5-8.8-11A4.8 4.8 0 0 1 12 6.2a4.8 4.8 0 0 1 8.8 2.3Z"/>
             <path d="M3.5 12h4l2-3 3 6 2-3h5"/>',

        'clapperboard' =>
            '<path d="M4 4h16v16H4z"/>
             <path d="m4 9 16-5"/>
             <path d="m8 4 3 5"/>
             <path d="m14 4 3 5"/>',

        'book-open' =>
            '<path d="M12 7v14"/>
             <path d="M3 18V5a2 2 0 0 1 2-2h2a5 5 0 0 1 5 5 5 5 0 0 1 5-5h2a2 2 0 0 1 2 2v13"/>
             <path d="M3 18h5a4 4 0 0 1 4 3 4 4 0 0 1 4-3h5"/>',

        'lightbulb' =>
            '<path d="M9 18h6"/>
             <path d="M10 22h4"/>
             <path d="M8 14a7 7 0 1 1 8 0c-1 .7-1.5 1.7-1.5 3h-5c0-1.3-.5-2.3-1.5-3Z"/>',

        'smartphone' =>
            '<rect x="6" y="2" width="12" height="20" rx="2"/>
             <path d="M11 18h2"/>',

        'circle-help' =>
            '<circle cx="12" cy="12" r="10"/>
             <path d="M9.5 9a2.5 2.5 0 1 1 4.1 1.9c-1 .8-1.6 1.2-1.6 2.6"/>
             <path d="M12 17h.01"/>',
    ];

    // Use a safe fallback for unknown icon names.
    $svgContent = $icons[$name] ?? $icons['circle-help'];

    return '<svg class="' . e($class) . '" xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $svgContent . '</svg>';
}

/** Flash message helpers */
function setFlash(string $type, string $message): void {

    $allowedTypes = ['success', 'danger', 'warning', 'info'];

    if (!in_array($type, $allowedTypes, true)) {
        $type = 'info';
    }

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

function getFlash(): ?array {

    if (
        !isset($_SESSION['flash']) ||
        !is_array($_SESSION['flash'])
    ) {
        return null;
    }

    $flash = $_SESSION['flash'];

    unset($_SESSION['flash']);

    if (
        !isset($flash['type'], $flash['message']) ||
        !is_string($flash['type']) ||
        !is_string($flash['message'])
    ) {
        return null;
    }

    $allowedTypes = ['success', 'danger', 'warning', 'info'];

    if (!in_array($flash['type'], $allowedTypes, true)) {
        $flash['type'] = 'info';
    }

    return $flash;
}

/** Fetch summary stats for the current user */
function getSummary(PDO $pdo, int $userId): array {

    $stmt = $pdo->prepare("
        SELECT
            SUM(
                CASE
                    WHEN type = 'income' THEN amount
                    ELSE 0
                END
            ) AS total_income,

            SUM(
                CASE
                    WHEN type = 'expense' THEN amount
                    ELSE 0
                END
            ) AS total_expenses

        FROM transactions
        WHERE user_id = ?
    ");

    $stmt->execute([$userId]);

    $row = $stmt->fetch();

    $income = (float) ($row['total_income'] ?? 0);
    $expenses = (float) ($row['total_expenses'] ?? 0);

    return [
        'income' => $income,
        'expenses' => $expenses,
        'balance' => $income - $expenses,
    ];
}

/** Fetch categories grouped by type */
function getCategories(PDO $pdo): array {

    $stmt = $pdo->query("
        SELECT id, name, type, icon
        FROM categories
        WHERE type IN ('income', 'expense')
        ORDER BY type, name
    ");

    $all = $stmt->fetchAll();

    $grouped = [
        'income' => [],
        'expense' => []
    ];

    foreach ($all as $cat) {

        if (isset($grouped[$cat['type']])) {
            $grouped[$cat['type']][] = $cat;
        }
    }

    return $grouped;
}

/** Validate a date in YYYY-MM-DD format */
function isValidDate(string $date): bool {

    $dateObject = DateTime::createFromFormat('!Y-m-d', $date);

    return (
        $dateObject !== false &&
        $dateObject->format('Y-m-d') === $date
    );
}

/** Fetch transactions with optional filters */
function getTransactions(
    PDO $pdo,
    int $userId,
    array $filters = [],
    int $limit = 50
): array {

    $limit = max(1, min($limit, 100));

    $where = ['t.user_id = :user_id'];

    $params = [
        ':user_id' => $userId
    ];

    if (
        isset($filters['type']) &&
        is_string($filters['type']) &&
        in_array($filters['type'], ['income', 'expense'], true)
    ) {
        $where[] = 't.type = :type';
        $params[':type'] = $filters['type'];
    }

    if (
        isset($filters['category']) &&
        is_string($filters['category']) &&
        trim($filters['category']) !== ''
    ) {
        $where[] = 't.category = :category';
        $params[':category'] = trim($filters['category']);
    }

    if (
        isset($filters['date_from']) &&
        is_string($filters['date_from']) &&
        isValidDate($filters['date_from'])
    ) {
        $where[] = 't.date >= :date_from';
        $params[':date_from'] = $filters['date_from'];
    }

    if (
        isset($filters['date_to']) &&
        is_string($filters['date_to']) &&
        isValidDate($filters['date_to'])
    ) {
        $where[] = 't.date <= :date_to';
        $params[':date_to'] = $filters['date_to'];
    }

    $sql = "
        SELECT t.*
        FROM transactions t
        WHERE " . implode(' AND ', $where) . "
        ORDER BY t.date DESC, t.created_at DESC
        LIMIT :limit
    ";

    $stmt = $pdo->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value, PDO::PARAM_STR);
    }

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll();
}

/** Return an SVG icon for a transaction category */
function categoryIcon(string $category): string {

    $icons = [
        // Income
        'Salary'        => 'briefcase',
        'Freelance'     => 'laptop',
        'Business'      => 'building',
        'Investment'    => 'chart',
        'Gift'          => 'gift',
        'Other Income'  => 'circle-dollar',

        // Expenses
        'Food & Dining'   => 'utensils',
        'Rent / Housing'  => 'house',
        'Transport'       => 'car',
        'Shopping'        => 'shopping-bag',
        'Healthcare'      => 'heart-pulse',
        'Entertainment'   => 'clapperboard',
        'Education'       => 'book-open',
        'Utilities'       => 'lightbulb',
        'Subscriptions'   => 'smartphone',
        'Other Expense'   => 'receipt',
    ];

    $iconName = $icons[$category] ?? 'wallet';

    return appIcon($iconName, 'category-icon-svg');
}
