<?php
require_once __DIR__ . '/includes/helpers.php';
requireLogin();
$user = currentUser();
$services = db()->query('SELECT * FROM services WHERE is_active = 1 ORDER BY category, name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = (int) ($_POST['service_id'] ?? 0);
    $link = trim($_POST['link'] ?? '');
    $quantity = (int) ($_POST['quantity'] ?? 0);

    $stmt = db()->prepare('SELECT * FROM services WHERE id = ? AND is_active = 1 LIMIT 1');
    $stmt->execute([$serviceId]);
    $service = $stmt->fetch();

    if (!$service || $link === '' || $quantity < (int) $service['min_qty'] || $quantity > (int) $service['max_qty']) {
        $_SESSION['flash_error'] = 'Invalid order details.';
        redirect('/new-order.php');
    }

    $charge = ((float) $service['price_per_1000'] / 1000) * $quantity;
    if ((float) $user['balance'] < $charge) {
        $_SESSION['flash_error'] = 'Insufficient balance.';
        redirect('/add-funds.php');
    }

    $apiResponse = smmApiRequest([
        'action' => 'add',
        'service' => $service['provider_service_id'],
        'link' => $link,
        'quantity' => $quantity,
    ]);

    if (isset($apiResponse['error']) || !isset($apiResponse['order'])) {
        $_SESSION['flash_error'] = 'Provider error: ' . ($apiResponse['error'] ?? 'Failed to place order');
        redirect('/new-order.php');
    }

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $updateBalance = $pdo->prepare('UPDATE users SET balance = balance - ? WHERE id = ?');
        $updateBalance->execute([$charge, $user['id']]);

        $insertOrder = $pdo->prepare(
            'INSERT INTO orders (user_id, service_id, provider_order_id, link, quantity, charge, status)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $insertOrder->execute([
            $user['id'],
            $service['id'],
            (string) $apiResponse['order'],
            $link,
            $quantity,
            $charge,
            'Pending',
        ]);
        $pdo->commit();
        $_SESSION['flash_success'] = 'Order placed successfully.';
    } catch (Throwable $e) {
        $pdo->rollBack();
        $_SESSION['flash_error'] = 'Order failed, try again.';
    }

    redirect('/order-history.php');
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="card auth">
    <h2>New Order</h2>
    <form method="post">
        <label>Service</label>
        <select name="service_id" required>
            <option value="">Select service</option>
            <?php foreach ($services as $service): ?>
                <option value="<?= e((string) $service['id']) ?>">
                    <?= e($service['name']) ?> (<?= e(formatCurrency((float) $service['price_per_1000'])) ?>/1000)
                </option>
            <?php endforeach; ?>
        </select>
        <input name="link" type="url" placeholder="Post or profile link" required>
        <input name="quantity" type="number" min="1" placeholder="Quantity" required>
        <button class="btn" type="submit">Submit Order</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
