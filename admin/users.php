<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $balance = (float) ($_POST['balance'] ?? 0);
    db()->prepare('UPDATE users SET balance = ? WHERE id = ?')->execute([$balance, $userId]);
    $_SESSION['flash_success'] = 'User updated.';
    redirect('/admin/users.php');
}

$users = db()->query('SELECT id, name, username, email, balance, is_admin, role, created_at FROM users ORDER BY id DESC')->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <h2>Manage Users</h2>
    <div class="table-wrap"><table>
        <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Balance</th><th>Role</th><th>Update Balance</th></tr></thead>
        <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e((string) $u['name']) ?></td>
                <td><?= e((string) ($u['username'] ?? '-')) ?></td>
                <td><?= e((string) $u['email']) ?></td>
                <td><?= e(formatCurrency((float) $u['balance'])) ?></td>
                <td><?= e((string) ((int) $u['is_admin'] === 1 ? strtoupper((string) $u['role']) : 'USER')) ?></td>
                <td>
                    <form method="post" class="inline-form">
                        <input type="hidden" name="user_id" value="<?= e((string) $u['id']) ?>">
                        <input type="number" step="0.01" min="0" name="balance" value="<?= e((string) $u['balance']) ?>">
                        <button class="btn" type="submit">Save</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
