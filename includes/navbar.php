<?php
// ============================================================
// includes/navbar.php
// Barre de navigation commune à toutes les pages
// ============================================================
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">

    <!-- Logo -->
    <a class="navbar-brand fw-bold" href="<?= BASE_URL ?>/index.php">🌿 Marché Fermier</a>

    <!-- Bouton hamburger mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Ouvrir le menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Liens de navigation -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <?php if (!isset($_SESSION['user'])): ?>
          <!-- Visiteur non connecté -->
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/index.php">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/connexion.php">Se connecter</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/inscription.php">S'inscrire</a>
          </li>

        <?php elseif ($_SESSION['user']['role'] === 'commercant'): ?>
          <!-- Commerçant connecté -->
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/commercant/dashboard.php">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/commercant/reserver.php">Réserver</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/commercant/historique.php">Mes réservations</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/commercant/profil.php">Mon profil</a>
          </li>
          <li class="nav-item">
            <form method="POST" action="<?= BASE_URL ?>/deconnexion.php"><?= csrf_field() ?><button class="nav-link text-danger border-0 bg-transparent" type="submit">Déconnexion</button></form>
          </li>

        <?php elseif ($_SESSION['user']['role'] === 'gestionnaire'): ?>
          <!-- Gestionnaire connecté -->
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/gestionnaire/dashboard.php">Accueil</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/gestionnaire/marches.php">Marchés</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/gestionnaire/stands.php">Stands</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/gestionnaire/reservations.php">Réservations</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="<?= BASE_URL ?>/gestionnaire/commercants.php">Commerçants</a>
          </li>
          <li class="nav-item">
            <form method="POST" action="<?= BASE_URL ?>/deconnexion.php"><?= csrf_field() ?><button class="nav-link text-danger border-0 bg-transparent" type="submit">Déconnexion</button></form>
          </li>
        <?php endif; ?>

      </ul>
    </div>
  </div>
</nav>