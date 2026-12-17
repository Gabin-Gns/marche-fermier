<?php
// ============================================================
// gestionnaire/reservations.php
// Liste de toutes les réservations
// ============================================================

require_once '../includes/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'gestionnaire') {
    header('Location: ' . BASE_URL . '/connexion.php');
    exit;
}

// Filtre par date
$filtre = $_GET['date'] ?? '';

if ($filtre) {
    $stmt = $pdo->prepare('
        SELECT r.*, c.nom, c.prenom, c.nom_boutique, s.numero, j.date_marche
        FROM reservation r
        JOIN commercant c ON r.id_commercant = c.id_commercant
        JOIN stand s ON r.id_stand = s.id_stand
        JOIN jour_marche j ON r.id_jour = j.id_jour
        WHERE j.date_marche = ?
        ORDER BY j.date_marche DESC
    ');
    $stmt->execute([$filtre]);
} else {
    $stmt = $pdo->query('
        SELECT r.*, c.nom, c.prenom, c.nom_boutique, s.numero, j.date_marche
        FROM reservation r
        JOIN commercant c ON r.id_commercant = c.id_commercant
        JOIN stand s ON r.id_stand = s.id_stand
        JOIN jour_marche j ON r.id_jour = j.id_jour
        ORDER BY j.date_marche DESC
    ');
}
$reservations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réservations — Gestionnaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">Toutes les réservations</h2>

  <!-- Filtre par date -->
  <form method="GET" class="d-flex gap-2 mb-4">
    <input type="date" name="date" class="form-control w-auto" value="<?= htmlspecialchars($filtre) ?>">
    <button type="submit" class="btn btn-outline-success">Filtrer</button>
    <a href="<?= BASE_URL ?>/gestionnaire/reservations.php" class="btn btn-outline-secondary">Réinitialiser</a>
  </form>

  <?php if (empty($reservations)): ?>
    <div class="alert alert-info">Aucune réservation trouvée.</div>
  <?php else: ?>
    <div class="table-responsive"><table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Date marché</th>
          <th>Commerçant</th>
          <th>Boutique</th>
          <th>Stand</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($r['date_marche'])) ?></td>
            <td><?= htmlspecialchars($r['prenom'] . ' ' . $r['nom']) ?></td>
            <td><?= htmlspecialchars($r['nom_boutique']) ?></td>
            <td><?= htmlspecialchars($r['numero']) ?></td>
            <td>
              <?php if ($r['statut'] === 'confirmee'): ?>
                <span class="badge bg-success">Confirmée</span>
              <?php else: ?>
                <span class="badge bg-danger">Annulée</span>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>