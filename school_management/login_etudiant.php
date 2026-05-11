<?php
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (login($email, $password, 'etudiant')) {
        header('Location: dashboard.php');
        exit;
    }

    $error = 'Email ou mot de passe etudiant incorrect.';
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion Etudiant - Gestion Ecole</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="auth-page">
<main class="container">
    <section class="panel login">
        <a class="back-link" href="index.php">Retour</a>
        <h1>Connexion Etudiant</h1>
        <p class="muted">Consultez vos notes et votre bulletin.</p>
        <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <label>Email
                <input type="email" name="email" required autofocus>
            </label>
            <label>Mot de passe
                <input type="password" name="password" required>
            </label>
            <button type="submit">Se connecter</button>
        </form>
    </section>
</main>
</body>
</html>
