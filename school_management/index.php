<?php
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion - Gestion Ecole</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<header class="auth-header">
    <a class="auth-brand" href="index.php">Gestion Ecole</a>
    <span>SQL • PHP • MySQL</span>
</header>

<main class="auth-shell">
    <section class="hero-panel">
        <div class="welcome-copy">
            <span class="eyebrow">Plateforme scolaire</span>
            <h1>Votre espace de gestion academique</h1>
            <p>Une interface unique pour suivre les etudiants, les enseignants, les cours, les notes et les bulletins.</p>
        </div>

        <div class="portal-grid">
            <a class="portal-card student" href="login_etudiant.php">
                <span class="portal-icon">ET</span>
                <span class="portal-content">
                    <strong>Espace Etudiant</strong>
                    <span>Consulter les notes, les moyennes et le bulletin personnel.</span>
                </span>
                <span class="portal-action">Entrer</span>
            </a>
            <a class="portal-card teacher" href="login_enseignant.php">
                <span class="portal-icon">EN</span>
                <span class="portal-content">
                    <strong>Espace Enseignant</strong>
                    <span>Voir les inscrits et saisir les evaluations de vos cours.</span>
                </span>
                <span class="portal-action">Entrer</span>
            </a>
            <a class="portal-card admin" href="login_admin.php">
                <span class="portal-icon">AD</span>
                <span class="portal-content">
                    <strong>Administration</strong>
                    <span>Gerer les filieres, les cours, les inscriptions et les profils.</span>
                </span>
                <span class="portal-action">Entrer</span>
            </a>
        </div>
    </section>
</main>
</body>
</html>
