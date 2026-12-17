<?php
// ============================================================
// gestionnaire/stands.php
// Gestion des stands
// ============================================================

require_once '../includes/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'gestionnaire') {
    header('Location: ' . BASE_URL . '/connexion.php');
    exit;
}

$erreur = '';
$succes = '';

// Une ressource ayant un historique ne doit pas être supprimée.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['supprimer'])) {
    $pdo->beginTransaction();
    $stmt = $pdo->prepare('SELECT id_stand FROM stand WHERE id_stand = ? FOR UPDATE');
    $stmt->execute([$_POST['supprimer']]); $stmt->fetch();
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM reservation WHERE id_stand = ?');
    $stmt->execute([$_POST['supprimer']]);
    if ($stmt->fetchColumn()) {
        $erreur = 'Suppression impossible : des réservations sont liées à cet élément. Conservez-le pour préserver l’historique.';
    } else {
        $stmt = $pdo->prepare('DELETE FROM stand WHERE id_stand = ?');
        $stmt->execute([$_POST['supprimer']]);
        $succes = 'Élément supprimé.';
    }
    $pdo->commit();
}
// Ajout ou modification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['supprimer'])) {
    $numero      = trim($_POST['numero'] ?? '');
    $longueur    = $_POST['longueur'] ?? '';
    $position    = trim($_POST['position'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $id_stand    = $_POST['id_stand'] ?? null;

    if (!$numero || !is_numeric($longueur) || $longueur <= 0 || $longueur > 999.99 || mb_strlen($numero) > 10 || mb_strlen($position) > 100 || strlen($description) > 65535) {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } else {
        try {
        if ($id_stand) {
            $stmt = $pdo->prepare('UPDATE stand SET numero = ?, longueur = ?, position = ?, description = ? WHERE id_stand = ?');
            $stmt->execute([$numero, $longueur, $position, $description, $id_stand]);
            $succes = 'Stand modifié avec succès.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO stand (numero, longueur, position, description) VALUES (?, ?, ?, ?)');
            $stmt->execute([$numero, $longueur, $position, $description]);
            $succes = 'Stand ajouté avec succès.';
        }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $erreur = 'Enregistrement impossible : vérifiez notamment que le numéro du stand est unique.';
        }
    }
}

// Récupère tous les stands
$stands = $pdo->query('SELECT * FROM stand ORDER BY numero ASC')->fetchAll();

// Stand à modifier
$standModifier = null;
if (isset($_GET['modifier'])) {
    $stmt = $pdo->prepare('SELECT * FROM stand WHERE id_stand = ?');
    $stmt->execute([$_GET['modifier']]);
    $standModifier = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion des stands — Gestionnaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des stands</h2>
    <a class="btn btn-success" href="?ajouter=1">+ Ajouter</a>
  </div>

  <?php if ($erreur): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>
  <?php if ($succes): ?>
    <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
  <?php endif; ?>

  <div class="table-responsive"><table class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Numéro</th>
        <th>Longueur</th>
        <th>Position</th>
        <th>Description</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($stands as $stand): ?>
        <tr>
          <td><?= htmlspecialchars($stand['numero']) ?></td>
          <td><?= $stand['longueur'] ?>m</td>
          <td><?= htmlspecialchars($stand['position']) ?></td>
          <td><?= htmlspecialchars($stand['description']) ?></td>
          <td>
            <a href="?modifier=<?= $stand['id_stand'] ?>" class="btn btn-sm btn-warning">✏️</a>
            <form method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce stand ?')"><?= csrf_field() ?><input type="hidden" name="supprimer" value="<?= $stand['id_stand'] ?>"><button class="btn btn-sm btn-danger" type="submit">🗑️</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalStand" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST"><?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title"><?= $standModifier ? 'Modifier' : 'Ajouter' ?> un stand</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?php if ($standModifier): ?>
            <input type="hidden" name="id_stand" value="<?= $standModifier['id_stand'] ?>">
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label">Numéro *</label>
            <input type="text" name="numero" class="form-control" required value="<?= htmlspecialchars($standModifier['numero'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Longueur (m) *</label>
            <input type="number" step="0.5" name="longueur" class="form-control" required value="<?= $standModifier['longueur'] ?? '' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Position</label>
            <input type="text" name="position" class="form-control" value="<?= htmlspecialchars($standModifier['position'] ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control"><?= htmlspecialchars($standModifier['description'] ?? '') ?></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
          <button type="submit" class="btn btn-success">Enregistrer</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php if ($standModifier || isset($_GET['ajouter'])): ?>
<script>
  document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('modalStand')).show();
  });
</script>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
