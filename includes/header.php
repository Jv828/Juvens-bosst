<?php
require_once __DIR__ . '/helpers.php';
$user = currentUser();
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/index.php', PHP_URL_PATH) ?: '/index.php';
$isHome = $path === '/' || $path === '/index.php';
$title = $isHome ? 'Boost-Sociale | SMM Panel Professionnel' : SITE_NAME;
$description = 'Boost-Sociale: panel SMM rapide et fiable pour followers, likes, views et abonnés.';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($description) ?>">
    <meta name="robots" content="index,follow">
    <link rel="canonical" href="<?= e((isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . $path) ?>">
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
<nav class="nav">
    <div class="container nav-wrap">
        <a class="brand" href="/index.php">Boost-Sociale</a>
        <button class="menu-toggle" id="menuToggle">☰</button>
        <div class="links" id="navLinks">
            <a href="/services.php">Services</a>
            <a href="/contact.php">Contact</a>
            <?php if ($user): ?>
                <a href="/dashboard.php">Dashboard</a>
                <?php if (isAdmin()): ?><a href="/admin/index.php">Admin</a><?php endif; ?>
                <a href="/logout.php">Logout</a>
            <?php else: ?>
                <a href="/login.php">Login</a>
                <a href="/register.php" class="btn">Sign up</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container">
<?php if ($msg = flash('flash_success')): ?><div class="alert success"><?= e($msg) ?></div><?php endif; ?>
<?php if ($msg = flash('flash_error')): ?><div class="alert error"><?= e($msg) ?></div><?php endif; ?>
