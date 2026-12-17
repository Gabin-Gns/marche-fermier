<?php
// ============================================================
// commercant/reserver.php
// Réservation d'un stand
// ============================================================

require_once '../includes/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'commercant') {
    header('Location: ' . BASE_URL . '/connexion.php');
    exit;
}

$id     = $_SESSION['user']['id'];
$erreur = '';
$succes = '';

// Récupère les jours de marché disponibles
$jours = $pdo->query('
    SELECT * FROM jour_marche
    WHERE date_marche >= CURDATE()
    AND statut = "ouvert"
    ORDER BY date_marche ASC
')->fetchAll();

// Récupère tous les stands
$stands = $pdo->query('SELECT * FROM stand ORDER BY numero ASC')->fetchAll();

// Traitement : les contraintes SQL protègent aussi les demandes simultanées.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_jour = filter_input(INPUT_POST, 'id_jour', FILTER_VALIDATE_INT);
    $id_stand = filter_input(INPUT_POST, 'id_stand', FILTER_VALIDATE_INT);
    try {
        if (!$id_jour || !$id_stand) throw new RuntimeException('Veuillez sélectionner un jour et un stand.');
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('SELECT * FROM jour_marche WHERE id_jour = ? FOR UPDATE');
        $stmt->execute([$id_jour]);
        $jourChoisi = $stmt->fetch();
        if (!$jourChoisi || $jourChoisi['statut'] !== 'ouvert' || $jourChoisi['date_marche'] < date('Y-m-d')) throw new RuntimeException('Ce marché est fermé ou sa date est passée.');
        $stmt = $pdo->prepare('SELECT id_stand FROM stand WHERE id_stand = ? FOR UPDATE');
        $stmt->execute([$id_stand]);
        if (!$stmt->fetch()) throw new RuntimeException('Ce stand n’existe plus.');
        $stmt = $pdo->prepare('SELECT id_reservation FROM reservation WHERE id_jour = ? AND statut = "confirmee" AND (id_stand = ? OR id_commercant = ?)');
        $stmt->execute([$id_jour, $id_stand, $id]);
        if ($stmt->fetch()) throw new RuntimeException('Le stand est déjà réservé, ou vous avez déjà une réservation ce jour-là.');
        $stmt = $pdo->prepare('INSERT INTO reservation (id_commercant, id_stand, id_jour) VALUES (?, ?, ?)');
        $stmt->execute([$id, $id_stand, $id_jour]);
        $pdo->commit();
        header('Location: ' . BASE_URL . '/commercant/historique.php'); exit;
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        error_log($e->getMessage());
        $erreur = 'Réservation impossible. Actualisez les disponibilités et réessayez. Si le problème persiste, contactez le gestionnaire.';
    } catch (RuntimeException $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        $erreur = $e->getMessage();
    }
}
$selectedDay = (int)($_POST['id_jour'] ?? $_GET['id_jour'] ?? 0);
// Récupère les stands déjà réservés pour le jour sélectionné
$standsReserves = [];
if (isset($_POST['id_jour']) || isset($_GET['id_jour'])) {
    $id_jour_filtre = $_POST['id_jour'] ?? $_GET['id_jour'];
    $stmt = $pdo->prepare('SELECT id_stand FROM reservation WHERE id_jour = ? AND statut = "confirmee"');
    $stmt->execute([$id_jour_filtre]);
    $standsReserves = array_column($stmt->fetchAll(), 'id_stand');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Réserver un stand — Marché Fermier</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">
  <h2 class="mb-4">Réserver un stand</h2>

  <?php if ($erreur): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
  <?php endif; ?>

  <?php if ($succes): ?>
    <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
  <?php endif; ?>

  <?php if (empty($jours)): ?>
    <div class="alert alert-info">Aucun jour de marché disponible pour le moment.</div>
  <?php else: ?>

    <form method="GET">

      <!-- Étape 1 : Choisir un jour -->
      <div class="mb-4">
        <h5>Étape 1 — Choisir un jour de marché</h5>
        <select name="id_jour" class="form-select" required onchange="this.form.submit()" aria-label="Jour du marché">
          <option value="">— Sélectionnez un jour —</option>
          <?php foreach ($jours as $jour): ?>
            <option value="<?= $jour['id_jour'] ?>"
              <?= ($selectedDay == $jour['id_jour']) ? 'selected' : '' ?>>
              <?= date('d/m/Y', strtotime($jour['date_marche'])) ?>
              (<?= $jour['heure_ouverture'] ?> - <?= $jour['heure_fermeture'] ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <noscript><button class="btn btn-success">Afficher les stands</button></noscript>
    </form>
    <form method="POST"><?= csrf_field() ?>
    <input type="hidden" name="id_jour" value="<?= $selectedDay ?>">
    <!-- Étape 2 : Choisir un stand -->
      <?php if ($selectedDay && in_array($selectedDay, array_column($jours, 'id_jour'))): ?>
      <div class="mb-4">
        <h5>Étape 2 — Choisir un stand</h5>
        <div class="row g-2">
          <?php foreach ($stands as $stand): ?>
            <?php $reserve = in_array($stand['id_stand'], $standsReserves); ?>
            <div class="col-md-2">
              <div class="form-check">
                <input
                  class="form-check-input"
                  type="radio"
                  name="id_stand"
                  id="stand_<?= $stand['id_stand'] ?>"
                  value="<?= $stand['id_stand'] ?>"
                  <?= $reserve ? 'disabled' : '' ?>
                  required
                >
                <label class="form-check-label <?= $reserve ? 'text-danger' : 'text-success' ?>" for="stand_<?= $stand['id_stand'] ?>">
                  <?= htmlspecialchars($stand['numero']) ?>
                  (<?= $stand['longueur'] ?>m)
                  <span class="stand-status"><?= $reserve ? 'Déjà réservé' : 'Disponible' ?></span>
                  <span class="stand-position"><?= htmlspecialchars($stand['position'] ?? '') ?></span>
                </label>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <small class="text-muted">Les stands déjà réservés sont désactivés. Un seul stand peut être réservé par commerçant et par jour.</small>
      </div>

      <button type="submit" class="btn btn-success">Confirmer la réservation</button>
      <?php endif; ?>

    </form>
  <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
