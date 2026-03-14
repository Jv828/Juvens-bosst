<?php
require_once __DIR__ . '/includes/helpers.php';

$stats = ['orders' => 0, 'users' => 0, 'services' => 0];

try {
    $stats['orders'] = (int) db()->query('SELECT COUNT(*) FROM orders')->fetchColumn();
    $stats['users'] = (int) db()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    $stats['services'] = (int) db()->query('SELECT COUNT(*) FROM services WHERE is_active = 1')->fetchColumn();
} catch (Throwable $e) {
    // Keep fallback values for first-time installs before DB setup.
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero hero-home">
    <div class="hero-content">
        <p class="hero-badge">SMM Panel Professionnel</p>
        <h1>Boostez vos réseaux sociaux rapidement</h1>
        <p>Boost-Sociale vous aide à développer Instagram, TikTok, Facebook et YouTube avec des services rapides, fiables et des prix compétitifs.</p>
        <div class="row">
            <a href="/register.php" class="btn">Commencer maintenant</a>
            <a href="/services.php" class="btn outline">Voir les services</a>
        </div>
    </div>
</section>

<section class="card">
    <h2>Nos services populaires</h2>
    <div class="grid4">
        <article class="feature-item"><h3>Instagram followers</h3><p>Augmentez votre crédibilité et votre audience.</p></article>
        <article class="feature-item"><h3>TikTok views</h3><p>Boostez la portée de vos vidéos rapidement.</p></article>
        <article class="feature-item"><h3>Facebook likes</h3><p>Renforcez l'engagement sur vos publications.</p></article>
        <article class="feature-item"><h3>YouTube views</h3><p>Accélérez la croissance de vos chaînes et vidéos.</p></article>
    </div>
</section>

<section class="card">
    <h2>Pourquoi nous choisir</h2>
    <div class="grid4">
        <article class="feature-item"><h3>Livraison rapide</h3></article>
        <article class="feature-item"><h3>Services fiables</h3></article>
        <article class="feature-item"><h3>Support 24/7</h3></article>
        <article class="feature-item"><h3>Prix abordables</h3></article>
    </div>
</section>

<section class="grid3">
    <article class="card stat-card"><h3>Nombre de commandes</h3><p class="metric"><?= e(number_format($stats['orders'])) ?></p></article>
    <article class="card stat-card"><h3>Nombre d'utilisateurs</h3><p class="metric"><?= e(number_format($stats['users'])) ?></p></article>
    <article class="card stat-card"><h3>Services disponibles</h3><p class="metric"><?= e(number_format($stats['services'])) ?></p></article>
</section>

<section class="card">
    <h2>Témoignages clients</h2>
    <div class="grid3 testimonials">
        <blockquote class="feature-item">"Service très rapide, mes commandes sont livrées en quelques minutes."<cite>— Jean M.</cite></blockquote>
        <blockquote class="feature-item">"Interface claire, prix corrects et support réactif."<cite>— Sarah L.</cite></blockquote>
        <blockquote class="feature-item">"Excellent pour lancer mes comptes sociaux sans stress."<cite>— David R.</cite></blockquote>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
