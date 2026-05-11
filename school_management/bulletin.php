<?php
require_once __DIR__ . '/config/auth.php';
require_login();

$user = current_user();
$students = [];

if ($user['role'] === 'etudiant') {
    $selectedStudent = (int) $user['id_etudiant'];
} else {
    $students = db()->query('SELECT id_etudiant, CONCAT(matricule, " - ", prenom, " ", nom) AS label FROM etudiants ORDER BY nom')->fetchAll();
    $selectedStudent = (int) ($_GET['id_etudiant'] ?? ($students[0]['id_etudiant'] ?? 0));
}

$rows = [];
$average = null;
if ($selectedStudent > 0) {
    $stmt = db()->prepare('SELECT * FROM vue_bulletin WHERE id_etudiant = ? ORDER BY semestre, intitule');
    $stmt->execute([$selectedStudent]);
    $rows = $stmt->fetchAll();

    $stmt = db()->prepare('
        SELECT ROUND(SUM(note * coefficient) / SUM(coefficient), 2) AS moyenne
        FROM vue_bulletin
        WHERE id_etudiant = ?
    ');
    $stmt->execute([$selectedStudent]);
    $average = $stmt->fetchColumn();
}

require __DIR__ . '/includes/header.php';
?>
<section class="panel">
    <h1>Bulletin</h1>
    <?php if ($user['role'] !== 'etudiant'): ?>
        <form method="get" class="form-grid">
            <label>Etudiant
                <select name="id_etudiant" onchange="this.form.submit()">
                    <?php foreach ($students as $student): ?>
                        <option value="<?= (int) $student['id_etudiant'] ?>" <?= $selectedStudent === (int) $student['id_etudiant'] ? 'selected' : '' ?>><?= e($student['label']) ?></option>
                    <?php endforeach; ?>
                </select>
            </label>
        </form>
    <?php endif; ?>
    <?php if ($average !== null): ?>
        <p class="muted">Moyenne generale ponderee: <strong><?= e((string) $average) ?>/20</strong></p>
    <?php endif; ?>
</section>

<section class="panel">
    <div class="table-wrap">
        <table>
            <thead><tr><th>Semestre</th><th>Cours</th><th>Coefficient</th><th>Note</th><th>Statut</th></tr></thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <td><?= e((string) $row['semestre']) ?></td>
                    <td><?= e($row['intitule']) ?></td>
                    <td><?= e((string) $row['coefficient']) ?></td>
                    <td><?= e((string) $row['note']) ?></td>
                    <td><?= e($row['statut']) ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
