<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

$stats = [
    'users' => (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'orders' => (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
    'revenue' => (float) db()->query('SELECT COALESCE(SUM(charge),0) FROM orders')->fetchColumn(),
    'services' => (int) db()->query('SELECT COUNT(*) FROM services')->fetchColumn(),
];

$adminInfo = db()->query("SELECT name, username, email, role FROM users WHERE is_admin = 1 ORDER BY id ASC LIMIT 1")->fetch();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="grid3">
    <article class="card"><h3>Total Users</h3><p class="metric"><?= e((string) $stats['users']) ?></p></article>
    <article class="card"><h3>Total Orders</h3><p class="metric"><?= e((string) $stats['orders']) ?></p></article>
    <article class="card"><h3>Total Revenue</h3><p class="metric"><?= e(formatCurrency($stats['revenue'])) ?></p></article>
</section>
<section class="card">
    <h2>Super Admin Account</h2>
    <p><strong>Name:</strong> <?= e((string) ($adminInfo['name'] ?? 'Admin Boost-Sociale')) ?></p>
    <p><strong>Username:</strong> <?= e((string) ($adminInfo['username'] ?? 'admin')) ?></p>
    <p><strong>Email:</strong> <?= e((string) ($adminInfo['email'] ?? 'admin@boost-sociale.com')) ?></p>
    <p><strong>Role:</strong> <?= e(strtoupper((string) ($adminInfo['role'] ?? 'super_admin'))) ?></p>
    <h3>Permissions</h3>
    <ul>
        <li>Gérer les utilisateurs</li>
        <li>Ajouter / modifier / supprimer les services</li>
        <li>Connecter et gérer l'API fournisseur</li>
        <li>Voir toutes les commandes</li>
        <li>Valider les paiements</li>
        <li>Gérer les wallets des utilisateurs</li>
        <li>Modifier les prix et les marges</li>
    </ul>
    <p><strong>API URL:</strong> <?= e(PROVIDER_API_URL) ?></p>
</section>
<section class="card">
    <h2>Admin Controls</h2>
    <div class="row">
        <a class="btn" href="/admin/users.php">Manage Users</a>
        <a class="btn" href="/admin/orders.php">View Orders</a>
        <a class="btn" href="/admin/services.php">Manage Services</a>
        <a class="btn" href="/admin/providers.php">API Providers</a>
        <a class="btn" href="/admin/funds.php">Fund Requests</a>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
