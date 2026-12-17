<?php
// ============================================================
// gestionnaire/dashboard.php
// Tableau de bord du gestionnaire
// ============================================================

require_once '../includes/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'gestionnaire') {
    header('Location: ' . BASE_URL . '/connexion.php');
    exit;
}

// Statistiques globales
$nbMarches     = $pdo->query('SELECT COUNT(*) FROM jour_marche WHERE date_marche >= CURDATE()')->fetchColumn();
$nbStands      = $pdo->query('SELECT COUNT(*) FROM stand')->fetchColumn();
$nbReservations = $pdo->query('SELECT COUNT(*) FROM reservation WHERE statut = "confirmee"')->fetchColumn();
$nbCommercants = $pdo->query('SELECT COUNT(*) FROM commercant')->fetchColumn();

// Prochain marché
$prochainMarche = $pdo->query('SELECT * FROM jour_marche WHERE date_marche >= CURDATE() ORDER BY date_marche ASC LIMIT 1')->fetch();

// Taux d'occupation du prochain marché
$tauxOccupation = 0;
if ($prochainMarche) {
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM reservation WHERE id_jour = ? AND statut = "confirmee"');
    $stmt->execute([$prochainMarche['id_jour']]);
    $nbReservationsProchain = $stmt->fetchColumn();
    $tauxOccupation = $nbStands > 0 ? round(($nbReservationsProchain / $nbStands) * 100) : 0;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tableau de bord — Gestionnaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">Tableau de bord — Gestionnaire</h2>

  <!-- Statistiques -->
  <div class="row g-3 mb-5">
    <div class="col-md-3">
      <div class="card text-white bg-success text-center">
        <div class="card-body">
          <h5>Marchés prévus</h5>
          <p class="display-6"><?= $nbMarches ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-primary text-center">
        <div class="card-body">
          <h5>Stands total</h5>
          <p class="display-6"><?= $nbStands ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning text-center">
        <div class="card-body">
          <h5>Réservations</h5>
          <p class="display-6"><?= $nbReservations ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-info text-center">
        <div class="card-body">
          <h5>Commerçants</h5>
          <p class="display-6"><?= $nbCommercants ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Prochain marché -->
  <?php if ($prochainMarche): ?>
  <div class="card mb-4">
    <div class="card-body">
      <h5>Prochain marché : <?= date('d/m/Y', strtotime($prochainMarche['date_marche'])) ?></h5>
      <p>Horaires : <?= $prochainMarche['heure_ouverture'] ?> — <?= $prochainMarche['heure_fermeture'] ?></p>
      <label>Taux d'occupation : <?= $tauxOccupation ?>%</label>
      <div class="progress">
        <div class="progress-bar bg-success" style="width: <?= $tauxOccupation ?>%"><?= $tauxOccupation ?>%</div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Raccourcis -->
  <div class="row g-3">
    <div class="col-md-3">
      <a href="<?= BASE_URL ?>/gestionnaire/marches.php" class="btn btn-outline-success w-100">Gérer les marchés</a>
    </div>
    <div class="col-md-3">
      <a href="<?= BASE_URL ?>/gestionnaire/stands.php" class="btn btn-outline-primary w-100">Gérer les stands</a>
    </div>
    <div class="col-md-3">
      <a href="<?= BASE_URL ?>/gestionnaire/reservations.php" class="btn btn-outline-warning w-100">Voir les réservations</a>
    </div>
    <div class="col-md-3">
      <a href="<?= BASE_URL ?>/gestionnaire/commercants.php" class="btn btn-outline-info w-100">Voir les commerçants</a>
    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>