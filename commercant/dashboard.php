<?php
// ============================================================
// commercant/dashboard.php
// Tableau de bord du commerçant
// ============================================================

require_once '../includes/config.php';

// Vérifie que l'utilisateur est connecté et est un commerçant
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'commercant') {
    header('Location: ' . BASE_URL . '/connexion.php');
    exit;
}

$id = $_SESSION['user']['id'];

// Récupère les prochaines réservations
$stmt = $pdo->prepare('
    SELECT r.*, s.numero, s.longueur, j.date_marche
    FROM reservation r
    JOIN stand s ON r.id_stand = s.id_stand
    JOIN jour_marche j ON r.id_jour = j.id_jour
    WHERE r.id_commercant = ?
    AND r.statut = "confirmee"
    AND j.date_marche >= CURDATE()
    ORDER BY j.date_marche ASC
    LIMIT 5
');
$stmt->execute([$id]);
$reservations = $stmt->fetchAll();

// Compte le total des réservations
$stmt = $pdo->prepare('SELECT COUNT(*) FROM reservation r JOIN jour_marche j ON j.id_jour = r.id_jour WHERE r.id_commercant = ? AND r.statut = "confirmee" AND j.date_marche >= CURDATE()');
$stmt->execute([$id]);
$total = $stmt->fetchColumn();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon espace — Marché Fermier</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">

  <h2 class="mb-4">Bonjour, <?= htmlspecialchars($_SESSION['user']['nom_boutique']) ?> 👋</h2>

  <!-- Statistiques -->
  <div class="row g-3 mb-5">
    <div class="col-md-4">
      <div class="card text-white bg-success">
        <div class="card-body">
          <h5 class="card-title">Réservations actives</h5>
          <p class="display-6"><?= $total ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-primary">
        <div class="card-body">
          <h5 class="card-title">Prochain marché</h5>
          <p class="display-6">
            <?= $reservations ? date('d/m/Y', strtotime($reservations[0]['date_marche'])) : '—' ?>
          </p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card text-white bg-warning">
        <div class="card-body">
          <h5 class="card-title">Réserver un stand</h5>
          <a href="<?= BASE_URL ?>/commercant/reserver.php" class="btn btn-light mt-2">Réserver →</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Prochaines réservations -->
  <h4 class="mb-3">Mes prochaines réservations</h4>

  <?php if (empty($reservations)): ?>
    <div class="alert alert-info">Aucune réservation à venir. <a href="<?= BASE_URL ?>/commercant/reserver.php">Réserver un stand</a></div>
  <?php else: ?>
    <div class="table-responsive"><table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Date du marché</th>
          <th>Stand</th>
          <th>Longueur</th>
          <th>Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($r['date_marche'])) ?></td>
            <td><?= htmlspecialchars($r['numero']) ?></td>
            <td><?= $r['longueur'] ?>m</td>
            <td><span class="badge bg-success">Confirmée</span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
    <a href="<?= BASE_URL ?>/commercant/historique.php" class="btn btn-outline-success">Voir tout l'historique</a>
  <?php endif; ?>

</div>

<?php require_once '../includes/footer.php'; ?>