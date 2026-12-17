<?php
// ============================================================
// gestionnaire/commercants.php
// Liste de tous les commerçants
// ============================================================

require_once '../includes/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'gestionnaire') {
    header('Location: ' . BASE_URL . '/connexion.php');
    exit;
}

// Recherche
$recherche = $_GET['q'] ?? '';

if ($recherche) {
    $stmt = $pdo->prepare('
        SELECT * FROM commercant
        WHERE nom LIKE ? OR prenom LIKE ? OR nom_boutique LIKE ?
        ORDER BY nom ASC
    ');
    $terme = '%' . $recherche . '%';
    $stmt->execute([$terme, $terme, $terme]);
} else {
    $stmt = $pdo->query('SELECT * FROM commercant ORDER BY nom ASC');
}
$commercants = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Commerçants — Gestionnaire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">Liste des commerçants</h2>

  <!-- Recherche -->
  <form method="GET" class="d-flex gap-2 mb-4">
    <input type="text" name="q" class="form-control w-auto" placeholder="Rechercher..." value="<?= htmlspecialchars($recherche) ?>">
    <button type="submit" class="btn btn-outline-success">Rechercher</button>
    <a href="<?= BASE_URL ?>/gestionnaire/commercants.php" class="btn btn-outline-secondary">Réinitialiser</a>
  </form>

  <?php if (empty($commercants)): ?>
    <div class="alert alert-info">Aucun commerçant trouvé.</div>
  <?php else: ?>
    <div class="table-responsive"><table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Boutique</th>
          <th>Email</th>
          <th>Téléphone</th>
          <th>Inscrit le</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($commercants as $c): ?>
          <tr>
            <td><?= htmlspecialchars($c['nom']) ?></td>
            <td><?= htmlspecialchars($c['prenom']) ?></td>
            <td><?= htmlspecialchars($c['nom_boutique']) ?></td>
            <td><?= htmlspecialchars($c['email']) ?></td>
            <td><?= htmlspecialchars($c['telephone']) ?></td>
            <td><?= date('d/m/Y', strtotime($c['created_at'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>