<?php
declare(strict_types=1);

require_once __DIR__ . '/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function login(string $email, string $password, ?string $expectedRole = null): bool
{
    $stmt = db()->prepare('SELECT * FROM utilisateurs WHERE email = ? AND actif = 1 LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['mot_de_passe'])) {
        return false;
    }

    if ($expectedRole !== null && $user['role'] !== $expectedRole) {
        return false;
    }

    $_SESSION['user'] = [
        'id_utilisateur' => (int) $user['id_utilisateur'],
        'nom' => $user['nom'],
        'email' => $user['email'],
        'role' => $user['role'],
        'id_enseignant' => $user['id_enseignant'] ? (int) $user['id_enseignant'] : null,
        'id_etudiant' => $user['id_etudiant'] ? (int) $user['id_etudiant'] : null,
    ];

    return true;
}

function logout(): void
{
    $_SESSION = [];
    session_destroy();
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: index.php');
        exit;
    }
}

function require_role(array $roles): void
{
    require_login();
    if (!in_array(current_user()['role'], $roles, true)) {
        http_response_code(403);
        exit('Acces refuse.');
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
