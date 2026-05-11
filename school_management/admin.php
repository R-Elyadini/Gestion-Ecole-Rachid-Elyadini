<?php
require_once __DIR__ . '/config/auth.php';
require_role(['admin']);

$entities = [
    'filieres' => [
        'title' => 'Filieres',
        'pk' => 'id_filiere',
        'fields' => ['nom' => 'text', 'niveau' => 'text', 'duree_annees' => 'number'],
        'query' => 'SELECT * FROM filieres ORDER BY nom',
    ],
    'enseignants' => [
        'title' => 'Enseignants',
        'pk' => 'id_enseignant',
        'fields' => ['nom' => 'text', 'prenom' => 'text', 'email' => 'email', 'specialite' => 'text'],
        'query' => 'SELECT * FROM enseignants ORDER BY nom, prenom',
    ],
    'etudiants' => [
        'title' => 'Etudiants',
        'pk' => 'id_etudiant',
        'fields' => ['id_filiere' => 'select:filieres', 'matricule' => 'text', 'nom' => 'text', 'prenom' => 'text', 'email' => 'email', 'date_naissance' => 'date'],
        'query' => 'SELECT e.*, f.nom AS filiere FROM etudiants e JOIN filieres f ON e.id_filiere = f.id_filiere ORDER BY e.nom, e.prenom',
    ],
    'cours' => [
        'title' => 'Cours',
        'pk' => 'id_cours',
        'fields' => ['id_filiere' => 'select:filieres', 'id_enseignant' => 'select:enseignants', 'intitule' => 'text', 'coefficient' => 'number', 'semestre' => 'number'],
        'query' => 'SELECT c.*, f.nom AS filiere, CONCAT(en.prenom, " ", en.nom) AS enseignant FROM cours c JOIN filieres f ON c.id_filiere = f.id_filiere JOIN enseignants en ON c.id_enseignant = en.id_enseignant ORDER BY c.intitule',
    ],
];

$entity = $_GET['entity'] ?? 'filieres';
if (!isset($entities[$entity])) {
    $entity = 'filieres';
}

$config = $entities[$entity];
$message = '';
$error = '';
$editRow = null;

function options_for(string $source): array
{
    if ($source === 'filieres') {
        return db()->query('SELECT id_filiere AS id, nom AS label FROM filieres ORDER BY nom')->fetchAll();
    }

    if ($source === 'enseignants') {
        return db()->query('SELECT id_enseignant AS id, CONCAT(prenom, " ", nom) AS label FROM enseignants ORDER BY nom')->fetchAll();
    }

    return [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        if (($_POST['action'] ?? '') === 'delete') {
            $stmt = db()->prepare("DELETE FROM {$entity} WHERE {$config['pk']} = ?");
            $stmt->execute([(int) $_POST['id']]);
            $message = 'Suppression effectuee.';
        } elseif (($_POST['action'] ?? '') === 'update') {
            $columns = array_keys($config['fields']);
            $values = array_map(fn ($field) => trim($_POST[$field] ?? ''), $columns);
            $assignments = implode(', ', array_map(fn ($field) => "$field = ?", $columns));
            $values[] = (int) $_POST['id'];
            $sql = "UPDATE {$entity} SET $assignments WHERE {$config['pk']} = ?";
            $stmt = db()->prepare($sql);
            $stmt->execute($values);
            $message = 'Modification effectuee.';
        } else {
            $columns = array_keys($config['fields']);
            $values = array_map(fn ($field) => trim($_POST[$field] ?? ''), $columns);
            $placeholders = implode(', ', array_fill(0, count($columns), '?'));
            $sql = "INSERT INTO {$entity} (" . implode(', ', $columns) . ") VALUES ($placeholders)";
            $stmt = db()->prepare($sql);
            $stmt->execute($values);
            $message = 'Ajout effectue.';
        }
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

if (isset($_GET['edit'])) {
    $stmt = db()->prepare("SELECT * FROM {$entity} WHERE {$config['pk']} = ?");
    $stmt->execute([(int) $_GET['edit']]);
    $editRow = $stmt->fetch() ?: null;
}

$rows = db()->query($config['query'])->fetchAll();

require __DIR__ . '/includes/header.php';
?>
<section class="panel">
    <h1>Administration</h1>
    <div class="tabs">
        <?php foreach ($entities as $key => $item): ?>
            <a class="<?= $key === $entity ? 'active' : '' ?>" href="admin.php?entity=<?= e($key) ?>"><?= e($item['title']) ?></a>
        <?php endforeach; ?>
    </div>
    <?php if ($message): ?><div class="alert success"><?= e($message) ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>

    <h2><?= $editRow ? 'Modifier' : 'Ajouter' ?> <?= e($config['title']) ?></h2>
    <form method="post" class="form-grid">
        <?php if ($editRow): ?>
            <input type="hidden" name="action" value="update">
            <input type="hidden" name="id" value="<?= (int) $editRow[$config['pk']] ?>">
        <?php endif; ?>
        <?php foreach ($config['fields'] as $field => $type): ?>
            <label><?= e(ucfirst(str_replace('_', ' ', $field))) ?>
                <?php if (str_starts_with($type, 'select:')): ?>
                    <?php $source = substr($type, 7); ?>
                    <select name="<?= e($field) ?>" required>
                        <?php foreach (options_for($source) as $option): ?>
                            <option value="<?= (int) $option['id'] ?>" <?= $editRow && (int) $editRow[$field] === (int) $option['id'] ? 'selected' : '' ?>><?= e($option['label']) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <input type="<?= e($type) ?>" name="<?= e($field) ?>" step="0.1" value="<?= e((string) ($editRow[$field] ?? '')) ?>" required>
                <?php endif; ?>
            </label>
        <?php endforeach; ?>
        <label>&nbsp;<button type="submit"><?= $editRow ? 'Modifier' : 'Ajouter' ?></button></label>
        <?php if ($editRow): ?>
            <label>&nbsp;<a class="button" href="admin.php?entity=<?= e($entity) ?>">Annuler</a></label>
        <?php endif; ?>
    </form>
</section>

<section class="panel">
    <h2>Liste</h2>
    <div class="table-wrap">
        <table>
            <thead>
            <tr>
                <?php if ($rows): foreach (array_keys($rows[0]) as $column): ?>
                    <th><?= e($column) ?></th>
                <?php endforeach; endif; ?>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?= e((string) $value) ?></td>
                    <?php endforeach; ?>
                    <td>
                        <div class="actions">
                            <a class="button" href="admin.php?entity=<?= e($entity) ?>&edit=<?= (int) $row[$config['pk']] ?>">Modifier</a>
                            <form method="post" data-confirm="Confirmer la suppression ?">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $row[$config['pk']] ?>">
                                <button class="danger" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
