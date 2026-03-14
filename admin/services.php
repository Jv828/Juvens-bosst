<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

if (isset($_GET['sync']) && $_GET['sync'] === '1') {
    $providerId = (int) db()->query('SELECT id FROM providers WHERE is_default = 1 LIMIT 1')->fetchColumn();
    if ($providerId > 0) {
        $result = syncServicesFromProvider($providerId);
        if ($result['ok']) {
            $_SESSION['flash_success'] = sprintf(
                'Sync terminé: %d traités (%d nouveaux, %d mis à jour).',
                $result['processed'],
                $result['inserted'],
                $result['updated']
            );
        } else {
            $_SESSION['flash_error'] = 'Erreur de synchronisation: ' . $result['error'];
        }
    } else {
        $_SESSION['flash_error'] = 'No default provider configured.';
    }
    redirect('/admin/services.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $price = (float) ($_POST['price_per_1000'] ?? 0);
    $active = isset($_POST['is_active']) ? 1 : 0;
    db()->prepare('UPDATE services SET price_per_1000 = ?, is_active = ? WHERE id = ?')->execute([$price, $active, $id]);
    $_SESSION['flash_success'] = 'Service updated.';
    redirect('/admin/services.php');
}

$services = db()->query('SELECT * FROM services ORDER BY category, name LIMIT 2000')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <div class="row between">
        <h2>Manage Services</h2>
        <a class="btn outline" href="/admin/services.php?sync=1">Sync from API (+30% margin)</a>
    </div>
    <div class="table-wrap"><table>
        <thead><tr><th>Category</th><th>Name</th><th>Type</th><th>Provider Rate</th><th>Selling Price</th><th>Active</th><th>Action</th></tr></thead>
        <tbody>
        <?php foreach ($services as $s): ?>
            <tr>
                <form method="post">
                    <input type="hidden" name="id" value="<?= e((string) $s['id']) ?>">
                    <td><?= e((string) $s['category']) ?></td>
                    <td><?= e((string) $s['name']) ?></td>
                    <td><?= e((string) ($s['service_type'] ?? 'default')) ?></td>
                    <td><?= e(formatCurrency((float) $s['provider_rate'])) ?></td>
                    <td><input type="number" step="0.0001" name="price_per_1000" value="<?= e((string) $s['price_per_1000']) ?>"></td>
                    <td><input type="checkbox" name="is_active" <?= (int) $s['is_active'] === 1 ? 'checked' : '' ?>></td>
                    <td><button class="btn" type="submit">Save</button></td>
                </form>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
