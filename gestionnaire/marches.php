<?php
// ============================================================
// gestionnaire/marches.php
// Gestion des jours de marché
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
    $stmt = $pdo->prepare('SELECT id_jour FROM jour_marche WHERE id_jour = ? FOR UPDATE');
    $stmt->execute([$_POST['supprimer']]); $stmt->fetch();
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM reservation WHERE id_jour = ?');
    $stmt->execute([$_POST['supprimer']]);
    if ($stmt->fetchColumn()) {
        $erreur = 'Suppression impossible : des réservations sont liées à cet élément. Conservez-le pour préserver l’historique.';
    } else {
        $stmt = $pdo->prepare('DELETE FROM jour_marche WHERE id_jour = ?');
        $stmt->execute([$_POST['supprimer']]);
        $succes = 'Élément supprimé.';
    }
    $pdo->commit();
}
// Ajout ou modification
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['supprimer'])) {
    $date_marche     = $_POST['date_marche'] ?? '';
    $heure_ouverture = $_POST['heure_ouverture'] ?? '';
    $heure_fermeture = $_POST['heure_fermeture'] ?? '';
    $statut          = $_POST['statut'] ?? 'ouvert';
    $id_jour         = $_POST['id_jour'] ?? null;

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date_marche) || date('Y-m-d', strtotime($date_marche)) !== $date_marche || !preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $heure_ouverture) || !preg_match('/^([01]\d|2[0-3]):[0-5]\d(:[0-5]\d)?$/', $heure_fermeture) || $heure_fermeture <= $heure_ouverture || !in_array($statut, ['ouvert', 'ferme'], true)) {
        $erreur = 'Vérifiez la date, les horaires (fermeture après ouverture) et le statut.';
    } else {
        if ($id_jour) {
            // Modification
            $stmt = $pdo->prepare('UPDATE jour_marche SET date_marche = ?, heure_ouverture = ?, heure_fermeture = ?, statut = ? WHERE id_jour = ?');
            $stmt->execute([$date_marche, $heure_ouverture, $heure_fermeture, $statut, $id_jour]);
            $succes = 'Jour de marché modifié avec succès.';
        } else {
            // Ajout
            $stmt = $pdo->prepare('INSERT INTO jour_marche (date_marche, heure_ouverture, heure_fermeture, statut) VALUES (?, ?, ?, ?)');
            $stmt->execute([$date_marche, $heure_ouverture, $heure_fermeture, $statut]);
            $succes = 'Jour de marché ajouté avec succès.';
        }
    }
}

// Récupère tous les jours
$jours = $pdo->query('SELECT * FROM jour_marche ORDER BY date_marche ASC')->fetchAll();

// Récupère le jour à modifier si présent
$jourModifier = null;
if (isset($_GET['modifier'])) {
    $stmt = $pdo->prepare('SELECT * FROM jour_marche WHERE id_jour = ?');
    $stmt->execute([$_GET['modifier']]);
    $jourModifier = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestion des marchés — Gestionnaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Gestion des jours de marché</h2>
    <a class="btn btn-success" href="?ajouter=1">+ Ajouter</a>
  </div>

  <?php if ($erreur): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>
  <?php if ($succes): ?>
    <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
  <?php endif; ?>

  <!-- Tableau des jours -->
  <div class="table-responsive"><table class="table table-striped table-hover">
    <thead class="table-dark">
      <tr>
        <th>Date</th>
        <th>Ouverture</th>
        <th>Fermeture</th>
        <th>Statut</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($jours as $jour): ?>
        <tr>
          <td><?= date('d/m/Y', strtotime($jour['date_marche'])) ?></td>
          <td><?= $jour['heure_ouverture'] ?></td>
          <td><?= $jour['heure_fermeture'] ?></td>
          <td>
            <?php if ($jour['statut'] === 'ouvert'): ?>
              <span class="badge bg-success">Ouvert</span>
            <?php else: ?>
              <span class="badge bg-danger">Fermé</span>
            <?php endif; ?>
          </td>
          <td>
            <a href="?modifier=<?= $jour['id_jour'] ?>" class="btn btn-sm btn-warning">✏️</a>
            <form method="POST" class="d-inline" onsubmit="return confirm('Supprimer ce jour de marché ?')"><?= csrf_field() ?><input type="hidden" name="supprimer" value="<?= $jour['id_jour'] ?>"><button class="btn btn-sm btn-danger" type="submit">🗑️</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
</div>

<!-- Modal Ajouter/Modifier -->
<div class="modal fade" id="modalMarche" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST"><?= csrf_field() ?>
        <div class="modal-header">
          <h5 class="modal-title"><?= $jourModifier ? 'Modifier' : 'Ajouter' ?> un jour de marché</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <?php if ($jourModifier): ?>
            <input type="hidden" name="id_jour" value="<?= $jourModifier['id_jour'] ?>">
          <?php endif; ?>
          <div class="mb-3">
            <label class="form-label">Date *</label>
            <input type="date" name="date_marche" class="form-control" required value="<?= $jourModifier['date_marche'] ?? '' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Heure d'ouverture *</label>
            <input type="time" name="heure_ouverture" class="form-control" required value="<?= $jourModifier['heure_ouverture'] ?? '08:00' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Heure de fermeture *</label>
            <input type="time" name="heure_fermeture" class="form-control" required value="<?= $jourModifier['heure_fermeture'] ?? '13:00' ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Statut</label>
            <select name="statut" class="form-select">
              <option value="ouvert" <?= ($jourModifier['statut'] ?? '') === 'ouvert' ? 'selected' : '' ?>>Ouvert</option>
              <option value="ferme" <?= ($jourModifier['statut'] ?? '') === 'ferme' ? 'selected' : '' ?>>Fermé</option>
            </select>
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

<?php if ($jourModifier || isset($_GET['ajouter'])): ?>
<script>
  // Ouvre automatiquement le modal si on est en mode modification
  document.addEventListener('DOMContentLoaded', function() {
    new bootstrap.Modal(document.getElementById('modalMarche')).show();
  });
</script>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>