<?php
require_once __DIR__ . '/../includes/helpers.php';
requireAdmin();

if (isset($_GET['approve'])) {
    $id = (int) $_GET['approve'];
    $txStmt = db()->prepare('SELECT * FROM wallet_transactions WHERE id = ? AND status = "pending" LIMIT 1');
    $txStmt->execute([$id]);
    $tx = $txStmt->fetch();

    if ($tx) {
        $pdo = db();
        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE wallet_transactions SET status = "approved" WHERE id = ?')->execute([$id]);
            $pdo->prepare('UPDATE users SET balance = balance + ? WHERE id = ?')->execute([(float) $tx['amount'], (int) $tx['user_id']]);
            $pdo->commit();
            $_SESSION['flash_success'] = 'Fund request approved.';
        } catch (Throwable $e) {
            $pdo->rollBack();
            $_SESSION['flash_error'] = 'Approval failed.';
        }
    }

    redirect('/admin/funds.php');
}

$transactions = db()->query(
    'SELECT wt.*, u.email
     FROM wallet_transactions wt
     INNER JOIN users u ON u.id = wt.user_id
     ORDER BY wt.id DESC'
)->fetchAll();

require_once __DIR__ . '/../includes/header.php';
?>
<section class="card">
    <h2>Wallet Top-up Requests</h2>
    <div class="table-wrap"><table><thead><tr><th>User</th><th>Amount</th><th>Status</th><th>Date</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($transactions as $tx): ?>
        <tr>
            <td><?= e($tx['email']) ?></td>
            <td><?= e(formatCurrency((float) $tx['amount'])) ?></td>
            <td><?= e($tx['status']) ?></td>
            <td><?= e($tx['created_at']) ?></td>
            <td>
                <?php if ($tx['status'] === 'pending'): ?>
                    <a class="btn" href="/admin/funds.php?approve=<?= e((string) $tx['id']) ?>">Approve</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
