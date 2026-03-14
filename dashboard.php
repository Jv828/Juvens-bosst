<?php
require_once __DIR__ . '/includes/helpers.php';
requireLogin();

$user = currentUser();

$totalOrdersStmt = db()->prepare('SELECT COUNT(*) FROM orders WHERE user_id = ?');
$totalOrdersStmt->execute([$user['id']]);
$totalOrders = (int) $totalOrdersStmt->fetchColumn();

$totalSpentStmt = db()->prepare('SELECT COALESCE(SUM(charge),0) FROM orders WHERE user_id = ?');
$totalSpentStmt->execute([$user['id']]);
$totalSpent = (float) $totalSpentStmt->fetchColumn();

require_once __DIR__ . '/includes/header.php';
?>
<section class="grid3">
    <article class="card"><h3>Wallet Balance</h3><p class="metric"><?= e(formatCurrency((float) $user['balance'])) ?></p></article>
    <article class="card"><h3>Total Orders</h3><p class="metric"><?= e((string) $totalOrders) ?></p></article>
    <article class="card"><h3>Total Spent</h3><p class="metric"><?= e(formatCurrency($totalSpent)) ?></p></article>
</section>
<section class="card">
    <h2>Quick Actions</h2>
    <div class="row">
        <a class="btn" href="/new-order.php">New Order</a>
        <a class="btn outline" href="/add-funds.php">Add Funds</a>
        <a class="btn outline" href="/order-history.php">Order History</a>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
