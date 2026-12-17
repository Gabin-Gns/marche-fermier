<?php
// ============================================================
// commercant/profil.php
// Modification du profil commerçant
// ============================================================

require_once '../includes/config.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'commercant') {
    header('Location: ' . BASE_URL . '/connexion.php');
    exit;
}

$id     = $_SESSION['user']['id'];
$erreur = '';
$succes = '';

// Récupère les données actuelles
$stmt = $pdo->prepare('SELECT * FROM commercant WHERE id_commercant = ?');
$stmt->execute([$id]);
$commercant = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom          = trim($_POST['nom'] ?? '');
    $prenom       = trim($_POST['prenom'] ?? '');
    $telephone    = trim($_POST['telephone'] ?? '');
    $nom_boutique = trim($_POST['nom_boutique'] ?? '');
    $ancien_mdp   = $_POST['ancien_mdp'] ?? '';
    $nouveau_mdp  = $_POST['nouveau_mdp'] ?? '';

    if (!$nom || !$prenom || !$nom_boutique) {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (mb_strlen($nom) > 100 || mb_strlen($prenom) > 100 || mb_strlen($nom_boutique) > 150 || mb_strlen($telephone) > 20) {
        $erreur = 'Un champ est trop long : nom et prénom 100 caractères, boutique 150, téléphone 20.';
    } elseif (strlen($nouveau_mdp) > 72) {
        $erreur = 'Le nouveau mot de passe doit contenir au maximum 72 octets.';
    } elseif (($ancien_mdp !== '' || $nouveau_mdp !== '') && ($ancien_mdp === '' || $nouveau_mdp === '')) {
        $erreur = 'Renseignez l’ancien et le nouveau mot de passe.';
    } elseif ($nouveau_mdp !== '' && strlen($nouveau_mdp) < 6) {
        $erreur = 'Le nouveau mot de passe doit contenir au moins 6 caractères.';
    } elseif ($nouveau_mdp !== '' && !password_verify($ancien_mdp, $commercant['mot_de_passe'])) {
        $erreur = 'Ancien mot de passe incorrect.';
    } else {
        // Met à jour les infos de base
        $stmt = $pdo->prepare('UPDATE commercant SET nom = ?, prenom = ?, telephone = ?, nom_boutique = ? WHERE id_commercant = ?');
        $stmt->execute([$nom, $prenom, $telephone, $nom_boutique, $id]);

        // Met à jour le mot de passe si renseigné
        if ($ancien_mdp && $nouveau_mdp) {
            if (!password_verify($ancien_mdp, $commercant['mot_de_passe'])) {
                $erreur = 'Ancien mot de passe incorrect.';
            } else {
                $hash = password_hash($nouveau_mdp, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare('UPDATE commercant SET mot_de_passe = ? WHERE id_commercant = ?');
                $stmt->execute([$hash, $id]);
            }
        }

        if (!$erreur) {
            // Met à jour la session
            $_SESSION['user']['nom']          = $nom;
            $_SESSION['user']['prenom']       = $prenom;
            $_SESSION['user']['nom_boutique'] = $nom_boutique;
            $succes = 'Profil mis à jour avec succès.';

            // Recharge les données
            $stmt = $pdo->prepare('SELECT * FROM commercant WHERE id_commercant = ?');
            $stmt->execute([$id]);
            $commercant = $stmt->fetch();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon profil — Marché Fermier</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once '../includes/navbar.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <h2 class="mb-4">Mon profil</h2>

      <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>
      <?php if ($succes): ?>
        <div class="alert alert-success"><?= htmlspecialchars($succes) ?></div>
      <?php endif; ?>

      <form method="POST"><?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Nom *</label>
          <input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($commercant['nom']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Prénom *</label>
          <input type="text" name="prenom" class="form-control" required value="<?= htmlspecialchars($commercant['prenom']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Téléphone</label>
          <input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($commercant['telephone']) ?>">
        </div>
        <div class="mb-3">
          <label class="form-label">Nom de la boutique *</label>
          <input type="text" name="nom_boutique" class="form-control" required value="<?= htmlspecialchars($commercant['nom_boutique']) ?>">
        </div>

        <hr>
        <h5>Changer le mot de passe</h5>

        <div class="mb-3">
          <label class="form-label">Ancien mot de passe</label>
          <input type="password" name="ancien_mdp" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">Nouveau mot de passe</label>
          <input type="password" name="nouveau_mdp" class="form-control">
        </div>

        <button type="submit" class="btn btn-success w-100">Enregistrer</button>
      </form>

    </div>
  </div>
</div>

<?php require_once '../includes/footer.php'; ?>
