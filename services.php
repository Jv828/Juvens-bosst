<?php
require_once __DIR__ . '/includes/helpers.php';
$services = db()->query('SELECT * FROM services WHERE is_active = 1 ORDER BY category, name')->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="card">
    <h2>Available Services</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Category</th><th>Service</th><th>Rate / 1000</th><th>Min</th><th>Max</th></tr></thead>
            <tbody>
            <?php foreach ($services as $service): ?>
                <tr>
                    <td><?= e($service['category']) ?></td>
                    <td><?= e($service['name']) ?></td>
                    <td><?= e(formatCurrency((float) $service['price_per_1000'])) ?></td>
                    <td><?= e((string) $service['min_qty']) ?></td>
                    <td><?= e((string) $service['max_qty']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
