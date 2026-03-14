<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

$orders = db()->query(
    'SELECT o.*, u.email, s.name AS service_name
     FROM orders o
     INNER JOIN users u ON u.id = o.user_id
     INNER JOIN services s ON s.id = o.service_id
     ORDER BY o.id DESC LIMIT 500'
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <h2>All Orders</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>User</th><th>Provider ID</th><th>Service</th><th>Qty</th><th>Charge</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        <?php foreach ($orders as $o): ?>
            <tr>
                <td><?= e($o['email']) ?></td>
                <td>#<?= e($o['provider_order_id']) ?></td>
                <td><?= e($o['service_name']) ?></td>
                <td><?= e((string) $o['quantity']) ?></td>
                <td><?= e(formatCurrency((float) $o['charge'])) ?></td>
                <td><?= e($o['status']) ?></td>
                <td><?= e($o['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
