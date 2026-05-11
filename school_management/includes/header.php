<?php
$user = current_user();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gestion Ecole</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <a class="brand" href="dashboard.php">Gestion Ecole</a>
    <?php if ($user): ?>
        <nav>
            <a href="dashboard.php">Tableau de bord</a>
            <?php if ($user['role'] === 'admin'): ?>
                <a href="admin.php">Administration</a>
                <a href="inscriptions.php">Inscriptions</a>
            <?php endif; ?>
            <?php if ($user['role'] === 'enseignant'): ?>
                <a href="notes.php">Notes</a>
            <?php endif; ?>
            <a href="bulletin.php">Bulletin</a>
            <a href="logout.php">Deconnexion</a>
        </nav>
    <?php endif; ?>
</header>
<main class="container">
