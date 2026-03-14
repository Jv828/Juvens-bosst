<?php
require_once __DIR__ . '/includes/helpers.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $message === '') {
        $_SESSION['flash_error'] = 'Please fill all fields correctly.';
    } else {
        $stmt = db()->prepare('INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)');
        $stmt->execute([$name, $email, $message]);
        $_SESSION['flash_success'] = 'Message sent successfully.';
        redirect('/contact.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="card auth">
    <h2>Contact Us</h2>
    <form method="post">
        <input name="name" placeholder="Your name" required>
        <input type="email" name="email" placeholder="Your email" required>
        <textarea name="message" placeholder="Your message" rows="5" required></textarea>
        <button type="submit" class="btn">Send message</button>
    </form>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
