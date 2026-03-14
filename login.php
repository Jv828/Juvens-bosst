<?php
require_once __DIR__ . '/includes/helpers.php';

if (isLoggedIn()) {
    redirect('/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = db()->prepare('SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1');
    $stmt->execute([$identifier, $identifier]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['is_admin'] = (int) $user['is_admin'];
        $_SESSION['flash_success'] = 'Welcome back!';
        redirect('/dashboard.php');
    }

    $_SESSION['flash_error'] = 'Invalid credentials.';
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="auth card">
    <h2>Login</h2>
    <form method="post">
        <input name="identifier" placeholder="Email or Username" required>
        <input name="password" type="password" placeholder="Password" required>
        <button class="btn" type="submit">Login</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
