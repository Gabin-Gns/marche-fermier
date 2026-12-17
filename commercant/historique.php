<?php
// ============================================================
// commercant/historique.php
// Historique des réservations du commerçant
// ============================================================

require_once '../includes/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'commercant') {
    header('Location: ' . BASE_URL . '/connexion.php');
    exit;
}

$id = $_SESSION['user']['id'];

// Annulation d'une réservation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['annuler'])) {
    $id_reservation = $_POST['annuler'];

    // Vérifie que la réservation appartient au commerçant
    $stmt = $pdo->prepare('
        SELECT r.id_reservation, j.date_marche
        FROM reservation r
        JOIN jour_marche j ON r.id_jour = j.id_jour
        WHERE r.id_reservation = ? AND r.id_commercant = ?
    ');
    $stmt->execute([$id_reservation, $id]);
    $resa = $stmt->fetch();

    if ($resa && $resa['date_marche'] >= date('Y-m-d')) {
        // Annule la réservation
        $stmt = $pdo->prepare('UPDATE reservation SET statut = "annulee" WHERE id_reservation = ?');
        $stmt->execute([$id_reservation]);
    }
    header('Location: ' . BASE_URL . '/commercant/historique.php');
    exit;
}

// Récupère toutes les réservations
$stmt = $pdo->prepare('
    SELECT r.*, s.numero, s.longueur, j.date_marche
    FROM reservation r
    JOIN stand s ON r.id_stand = s.id_stand
    JOIN jour_marche j ON r.id_jour = j.id_jour
    WHERE r.id_commercant = ?
    ORDER BY j.date_marche DESC
');
$stmt->execute([$id]);
$reservations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mes réservations — Marché Fermier</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">Mes réservations</h2>

  <?php if (empty($reservations)): ?>
    <div class="alert alert-info">Aucune réservation trouvée.</div>
  <?php else: ?>
    <div class="table-responsive"><table class="table table-striped table-hover">
      <thead class="table-dark">
        <tr>
          <th>Date du marché</th>
          <th>Stand</th>
          <th>Longueur</th>
          <th>Statut</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reservations as $r): ?>
          <tr>
            <td><?= date('d/m/Y', strtotime($r['date_marche'])) ?></td>
            <td><?= htmlspecialchars($r['numero']) ?></td>
            <td><?= $r['longueur'] ?>m</td>
            <td>
              <?php if ($r['statut'] === 'confirmee'): ?>
                <span class="badge bg-success">Confirmée</span>
              <?php else: ?>
                <span class="badge bg-danger">Annulée</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if ($r['statut'] === 'confirmee' && $r['date_marche'] >= date('Y-m-d')): ?>
                <form method="POST" class="d-inline" onsubmit="return confirm('Confirmer l\'annulation ?')"><?= csrf_field() ?><input type="hidden" name="annuler" value="<?= $r['id_reservation'] ?>"><button class="btn btn-sm btn-danger" type="submit">
                  Annuler
                </button></form>
              <?php else: ?>
                —
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table></div>
  <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>