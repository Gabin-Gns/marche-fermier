<?php
require_once 'includes/config.php';

if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['role'] === 'gestionnaire') {
        header('Location: ' . BASE_URL . '/gestionnaire/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . '/commercant/dashboard.php');
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Marché Fermier — Accueil</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>


<body>
<?php require_once 'includes/navbar.php'; ?>

<!-- Hero -->
<div class="hero text-white py-5">
  <div class="container text-center">
    <p class="eyebrow">LE RENDEZ-VOUS DES PRODUCTEURS</p>
    <h1 class="display-4 fw-bold">🌿 Marché Fermier</h1>
    <p class="lead">Réservez votre stand en quelques clics</p>
    <a href="<?= BASE_URL ?>/inscription.php" class="btn btn-light btn-lg me-2">S'inscrire</a>
    <a href="<?= BASE_URL ?>/connexion.php" class="btn btn-outline-light btn-lg">Se connecter</a>
  </div>
</div>

<!-- Avantages -->
<div class="container py-5">
  <div class="row text-center g-4">
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <div class="display-4 mb-3">🏪</div>
          <h5 class="card-title">Réservez</h5>
          <p class="card-text">Choisissez votre stand parmi les emplacements disponibles.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <div class="display-4 mb-3">📅</div>
          <h5 class="card-title">Planifiez</h5>
          <p class="card-text">Consultez le calendrier des marchés et organisez votre présence.</p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100 shadow-sm">
        <div class="card-body">
          <div class="display-4 mb-3">🗺️</div>
          <h5 class="card-title">Visualisez</h5>
          <p class="card-text">Consultez les emplacements et choisissez le stand adapté à votre activité.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>