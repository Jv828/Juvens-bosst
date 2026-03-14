<?php
require_once __DIR__ . '/includes/helpers.php';

if (isLoggedIn()) {
    redirect('/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $username = strtolower(trim($_POST['username'] ?? ''));
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $validUsername = (bool) preg_match('/^[a-z0-9_]{3,30}$/', $username);

    if ($name === '' || !$validUsername || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $_SESSION['flash_error'] = 'Please provide valid details (username 3-30 chars: a-z, 0-9, _, password min 6).';
    } else {
        $exists = db()->prepare('SELECT id FROM users WHERE email = ? OR username = ? LIMIT 1');
        $exists->execute([$email, $username]);
        if ($exists->fetch()) {
            $_SESSION['flash_error'] = 'Email or username already in use.';
        } else {
            $stmt = db()->prepare('INSERT INTO users (name, username, email, password, role) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute([$name, $username, $email, password_hash($password, PASSWORD_DEFAULT), 'user']);
            $_SESSION['flash_success'] = 'Registration successful. Login now.';
            redirect('/login.php');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="auth card">
    <h2>Create Account</h2>
    <form method="post">
        <input name="name" placeholder="Full name" required>
        <input name="username" placeholder="Username (ex: john_123)" required>
        <input name="email" type="email" placeholder="Email" required>
        <input name="password" type="password" placeholder="Password" required>
        <button class="btn" type="submit">Register</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
