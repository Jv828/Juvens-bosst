<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $apiUrl = trim($_POST['api_url'] ?? '');
    $apiKey = trim($_POST['api_key'] ?? '');

    if ($name !== '' && $apiUrl !== '' && $apiKey !== '') {
        db()->prepare('INSERT INTO providers (name, api_url, api_key, is_default) VALUES (?, ?, ?, 0)')->execute([$name, $apiUrl, $apiKey]);
        $_SESSION['flash_success'] = 'Provider added.';
    }
    redirect('/admin/providers.php');
}

if (isset($_GET['default'])) {
    $id = (int) $_GET['default'];
    db()->exec('UPDATE providers SET is_default = 0');
    db()->prepare('UPDATE providers SET is_default = 1 WHERE id = ?')->execute([$id]);
    $_SESSION['flash_success'] = 'Default provider updated.';
    redirect('/admin/providers.php');
}

$providers = db()->query('SELECT * FROM providers ORDER BY id DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="card auth">
    <h2>Add API Provider</h2>
    <form method="post">
        <input name="name" placeholder="Provider name" required>
        <input name="api_url" placeholder="API URL" required>
        <input name="api_key" placeholder="API Key" required>
        <button class="btn" type="submit">Add Provider</button>
    </form>
</section>
<section class="card">
    <h3>Providers</h3>
    <div class="table-wrap"><table><thead><tr><th>Name</th><th>URL</th><th>Default</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($providers as $p): ?>
        <tr>
            <td><?= e($p['name']) ?></td>
            <td><?= e($p['api_url']) ?></td>
            <td><?= (int) $p['is_default'] === 1 ? 'Yes' : 'No' ?></td>
            <td><a class="btn" href="/admin/providers.php?default=<?= e((string) $p['id']) ?>">Set default</a></td>
        </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
