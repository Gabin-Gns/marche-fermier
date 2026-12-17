<?php
// ============================================================
// inscription.php
// Inscription d'un nouveau commerçant
// ============================================================

require_once 'includes/config.php';

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération et nettoyage des données
    $nom          = trim($_POST['nom'] ?? '');
    $prenom       = trim($_POST['prenom'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $telephone    = trim($_POST['telephone'] ?? '');
    $nom_boutique = trim($_POST['nom_boutique'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';
    $confirmer    = $_POST['confirmer'] ?? '';

    // Validation
    if (!$nom || !$prenom || !$email || !$nom_boutique || !$mot_de_passe) {
        $erreur = 'Veuillez remplir tous les champs obligatoires.';
    } elseif (mb_strlen($nom) > 100 || mb_strlen($prenom) > 100 || mb_strlen($email) > 150 || mb_strlen($nom_boutique) > 150 || mb_strlen($telephone) > 20) {
        $erreur = 'Un champ est trop long : nom et prénom 100 caractères, email et boutique 150, téléphone 20.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = 'Adresse email invalide.';
    } elseif ($mot_de_passe !== $confirmer) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($mot_de_passe) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } elseif (strlen($mot_de_passe) > 72) {
        $erreur = 'Le mot de passe doit contenir au maximum 72 octets (les caractères accentués peuvent compter pour plusieurs octets).';
    } else {
        // Vérifie si l'email existe déjà
        $stmt = $pdo->prepare('SELECT id_commercant FROM commercant WHERE email = ?');
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $erreur = 'Cette adresse email est déjà utilisée.';
        } else {
            // Hash du mot de passe
            $hash = password_hash($mot_de_passe, PASSWORD_BCRYPT);

            try {
            // Insertion en base
            $stmt = $pdo->prepare('
                INSERT INTO commercant (nom, prenom, email, mot_de_passe, nom_boutique, telephone)
                VALUES (?, ?, ?, ?, ?, ?)
            ');
            $stmt->execute([$nom, $prenom, $email, $hash, $nom_boutique, $telephone]);

            $succes = 'Compte créé avec succès ! Vous pouvez vous connecter.';
            } catch (PDOException $e) { error_log($e->getMessage()); $erreur = 'Création impossible. Vérifiez notamment que votre adresse email n’est pas déjà utilisée.'; }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Inscription — Marché Fermier</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once 'includes/navbar.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">

      <h2 class="mb-4 text-center">Créer un compte</h2>

      <!-- Message d'erreur -->
      <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>

      <!-- Message de succès -->
      <?php if ($succes): ?>
        <div class="alert alert-success">
          <?= htmlspecialchars($succes) ?>
          <a href="<?= BASE_URL ?>/connexion.php">Se connecter</a>
        </div>
      <?php endif; ?>

      <form method="POST"><?= csrf_field() ?>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Nom *</label>
            <input type="text" name="nom" class="form-control" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Prénom *</label>
            <input type="text" name="prenom" class="form-control" required value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Téléphone</label>
          <input type="tel" name="telephone" class="form-control" value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Nom de la boutique *</label>
          <input type="text" name="nom_boutique" class="form-control" required value="<?= htmlspecialchars($_POST['nom_boutique'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Mot de passe *</label>
          <input type="password" name="mot_de_passe" class="form-control" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Confirmer le mot de passe *</label>
          <input type="password" name="confirmer" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success w-100">S'inscrire</button>
        <p class="text-center mt-3">Déjà un compte ? <a href="<?= BASE_URL ?>/connexion.php">Se connecter</a></p>
      </form>

    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
