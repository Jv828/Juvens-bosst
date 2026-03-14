<?php
require_once __DIR__ . '/includes/helpers.php';
requireLogin();
$user = currentUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $amount = (float) ($_POST['amount'] ?? 0);
    if ($amount < 1) {
        $_SESSION['flash_error'] = 'Minimum amount is $1.00';
    } else {
        $stmt = db()->prepare('INSERT INTO wallet_transactions (user_id, amount, status, note) VALUES (?, ?, ?, ?)');
        $stmt->execute([$user['id'], $amount, 'pending', 'Manual top-up request']);
        $_SESSION['flash_success'] = 'Fund request submitted. Admin will review soon.';
        redirect('/add-funds.php');
    }
}

$transactions = db()->prepare('SELECT * FROM wallet_transactions WHERE user_id = ? ORDER BY id DESC LIMIT 10');
$transactions->execute([$user['id']]);
$transactions = $transactions->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>
<section class="card auth">
    <h2>Add Funds</h2>
    <form method="post">
        <input name="amount" type="number" min="1" step="0.01" placeholder="Amount" required>
        <button class="btn" type="submit">Submit Request</button>
    </form>
</section>
<section class="card">
    <h3>Recent fund requests</h3>
    <div class="table-wrap"><table><thead><tr><th>Amount</th><th>Status</th><th>Date</th></tr></thead><tbody>
    <?php foreach ($transactions as $tx): ?>
        <tr><td><?= e(formatCurrency((float) $tx['amount'])) ?></td><td><?= e($tx['status']) ?></td><td><?= e($tx['created_at']) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
