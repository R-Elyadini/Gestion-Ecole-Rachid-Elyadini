<?php
require_once __DIR__ . '/config/auth.php';
require_role(['enseignant', 'admin']);

$user = current_user();
$message = '';
$error = '';

$teacherFilter = $user['role'] === 'enseignant' ? 'WHERE c.id_enseignant = ' . (int) $user['id_enseignant'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if ($user['role'] === 'enseignant') {
            $stmt = db()->prepare('SELECT COUNT(*) FROM cours WHERE id_cours = ? AND id_enseignant = ?');
            $stmt->execute([(int) $_POST['id_cours'], (int) $user['id_enseignant']]);
            if ((int) $stmt->fetchColumn() === 0) {
                throw new RuntimeException('Ce cours ne vous appartient pas.');
            }
        }

        $stmt = db()->prepare('INSERT INTO notes (id_etudiant, id_cours, valeur, type_eval) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            (int) $_POST['id_etudiant'],
            (int) $_POST['id_cours'],
            (float) $_POST['valeur'],
            trim($_POST['type_eval']),
        ]);
        $message = 'Note enregistree.';
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

$cours = db()->query("SELECT id_cours, intitule FROM cours c $teacherFilter ORDER BY intitule")->fetchAll();
$selectedCourse = (int) ($_GET['id_cours'] ?? ($cours[0]['id_cours'] ?? 0));

$students = [];
if ($selectedCourse > 0) {
    $stmt = db()->prepare('
        SELECT e.id_etudiant, CONCAT(e.matricule, " - ", e.prenom, " ", e.nom) AS label
        FROM inscriptions i
        JOIN etudiants e ON i.id_etudiant = e.id_etudiant
        WHERE i.id_cours = ?
        ORDER BY e.nom
    ');
    $stmt->execute([$selectedCourse]);
    $students = $stmt->fetchAll();
}

$notes = db()->query("
    SELECT n.*, CONCAT(e.prenom, ' ', e.nom) AS etudiant, c.intitule
    FROM notes n
    JOIN etudiants e ON n.id_etudiant = e.id_etudiant
    JOIN cours c ON n.id_cours = c.id_cours
    $teacherFilter
    ORDER BY n.date_saisie DESC
")->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="panel">
    <h1>Saisie des notes</h1>
    <?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
    <form method="get" class="form-grid">
        <label>Cours
            <select name="id_cours" onchange="this.form.submit()">
                <?php foreach ($cours as $course): ?>
                    <option value="<?= (int) $course['id_cours'] ?>" <?= $selectedCourse === (int) $course['id_cours'] ? 'selected' : '' ?>><?= e($course['intitule']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
    </form>
    <form method="post" class="form-grid">
        <input type="hidden" name="id_cours" value="<?= $selectedCourse ?>">
        <label>Etudiant
            <select name="id_etudiant" required>
                <?php foreach ($students as $student): ?>
                    <option value="<?= (int) $student['id_etudiant'] ?>"><?= e($student['label']) ?></option>
                <?php endforeach; ?>
            </select>
        </label>
        <label>Note /20
            <input type="number" name="valeur" min="0" max="20" step="0.25" required>
        </label>
        <label>Type evaluation
            <input name="type_eval" placeholder="Controle, Examen, Projet" required>
        </label>
        <label>&nbsp;<button type="submit">Enregistrer</button></label>
    </form>
</section>

<section class="panel">
    <h2>Dernieres notes</h2>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Etudiant</th><th>Cours</th><th>Note</th><th>Type</th><th>Date</th></tr></thead>
            <tbody>
            <?php foreach ($notes as $note): ?>
                <tr>
                    <td><?= e($note['etudiant']) ?></td>
                    <td><?= e($note['intitule']) ?></td>
                    <td><?= e((string) $note['valeur']) ?></td>
                    <td><?= e($note['type_eval']) ?></td>
                    <td><?= e($note['date_saisie']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
