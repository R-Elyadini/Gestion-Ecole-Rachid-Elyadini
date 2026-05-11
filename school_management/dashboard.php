<?php
require_once __DIR__ . '/config/auth.php';
require_login();

$stats = [
    'Filieres' => (int) db()->query('SELECT COUNT(*) FROM filieres')->fetchColumn(),
    'Enseignants' => (int) db()->query('SELECT COUNT(*) FROM enseignants')->fetchColumn(),
    'Etudiants' => (int) db()->query('SELECT COUNT(*) FROM etudiants')->fetchColumn(),
    'Cours' => (int) db()->query('SELECT COUNT(*) FROM cours')->fetchColumn(),
];

require __DIR__ . '/includes/header.php';
?>
<section class="panel">
    <h1>Tableau de bord</h1>
    <p class="muted">Bienvenue <?= e(current_user()['nom']) ?>, role: <?= e(current_user()['role']) ?>.</p>
</section>

<section class="grid">
    <?php foreach ($stats as $label => $value): ?>
        <article class="panel stat">
            <span class="muted"><?= e($label) ?></span>
            <strong><?= $value ?></strong>
        </article>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
