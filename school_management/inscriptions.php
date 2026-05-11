<?php
require_once __DIR__ . '/config/auth.php';
require_role(['admin']);

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['action'] ?? '') === 'delete') {
            $stmt = db()->prepare('DELETE FROM inscriptions WHERE id_inscription = ?');
            $stmt->execute([(int) $_POST['id_inscription']]);
            $message = 'Inscription supprimee.';
        } else {
            $stmt = db()->prepare('INSERT INTO inscriptions (id_etudiant, id_cours, annee_scolaire, statut) VALUES (?, ?, ?, ?)');
            $stmt->execute([
                (int) $_POST['id_etudiant'],
                (int) $_POST['id_cours'],
                trim($_POST['annee_scolaire']),
                $_POST['statut'],
            ]);
            $message = 'Inscription ajoutee.';
        }
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

$etudiants = db()->query('SELECT id_etudiant, CONCAT(matricule, " - ", prenom, " ", nom) AS label FROM etudiants ORDER BY nom')->fetchAll();
$cours = db()->query('SELECT id_cours, intitule AS label FROM cours ORDER BY intitule')->fetchAll();
$inscriptions = db()->query('
    SELECT i.*, CONCAT(e.prenom, " ", e.nom) AS etudiant, c.intitule
    FROM inscriptions i
    JOIN etudiants e ON i.id_etudiant = e.id_etudiant
    JOIN cours c ON i.id_cours = c.id_cours
    ORDER BY i.annee_scolaire DESC, e.nom
')->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="panel">
    <h1>Inscriptions</h1>
    <?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form-grid">
        <label>Etudiant
            <select name="id_etudiant" required>
                <?php foreach ($etudiants as $item): ?><option value="<?= (int) $item['id_etudiant'] ?>"><?= e($item['label']) ?></option><?php endforeach; ?>
            </select>
        </label>
        <label>Cours
            <select name="id_cours" required>
                <?php foreach ($cours as $item): ?><option value="<?= (int) $item['id_cours'] ?>"><?= e($item['label']) ?></option><?php endforeach; ?>
            </select>
        </label>
        <label>Annee scolaire
            <input name="annee_scolaire" value="2025-2026" required>
        </label>
        <label>Statut
            <select name="statut">
                <option value="inscrit">inscrit</option>
                <option value="valide">valide</option>
                <option value="abandon">abandon</option>
            </select>
        </label>
        <label>&nbsp;<button type="submit">Inscrire</button></label>
    </form>
</section>

<section class="panel">
    <h2>Liste des inscriptions</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Etudiant</th><th>Cours</th><th>Annee</th><th>Statut</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($inscriptions as $item): ?>
                <tr>
                    <td><?= e($item['etudiant']) ?></td>
                    <td><?= e($item['intitule']) ?></td>
                    <td><?= e($item['annee_scolaire']) ?></td>
                    <td><?= e($item['statut']) ?></td>
                    <td>
                        <form method="post" data-confirm="Supprimer cette inscription ?">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id_inscription" value="<?= (int) $item['id_inscription'] ?>">
                            <button class="danger" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
