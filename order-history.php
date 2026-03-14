<?php
require_once __DIR__ . '/includes/helpers.php';
requireLogin();
$user = currentUser();

if (isset($_GET['sync']) && $_GET['sync'] === '1') {
    $orders = db()->prepare('SELECT id, provider_order_id FROM orders WHERE user_id = ?');
    $orders->execute([$user['id']]);
    $orders = $orders->fetchAll();

    $stmt = db()->prepare('UPDATE orders SET status = ?, start_count = ?, remains = ? WHERE id = ?');
    foreach ($orders as $order) {
        $statusData = smmApiRequest(['action' => 'status', 'order' => $order['provider_order_id']]);
        if (!isset($statusData['status'])) {
            continue;
        }
        $stmt->execute([
            (string) $statusData['status'],
            (int) ($statusData['start_count'] ?? 0),
            (int) ($statusData['remains'] ?? 0),
            $order['id'],
        ]);
    }
    $_SESSION['flash_success'] = 'Order statuses synchronized.';
    redirect('/order-history.php');
}

$stmt = db()->prepare(
    'SELECT o.*, s.name AS service_name
     FROM orders o
     INNER JOIN services s ON s.id = o.service_id
     WHERE o.user_id = ?
     ORDER BY o.id DESC'
);
$stmt->execute([$user['id']]);
$orders = $stmt->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <div class="row between">
        <h2>Order History</h2>
        <a href="/order-history.php?sync=1" class="btn outline">Sync Status</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>ID</th><th>Service</th><th>Link</th><th>Qty</th><th>Charge</th><th>Status</th><th>Remains</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#<?= e($order['provider_order_id']) ?></td>
                    <td><?= e($order['service_name']) ?></td>
                    <td class="truncate"><?= e($order['link']) ?></td>
                    <td><?= e((string) $order['quantity']) ?></td>
                    <td><?= e(formatCurrency((float) $order['charge'])) ?></td>
                    <td><?= e($order['status']) ?></td>
                    <td><?= e((string) $order['remains']) ?></td>
                    <td><?= e($order['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
