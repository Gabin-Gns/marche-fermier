<?php
// ============================================================
// connexion.php
// Connexion commerçant et gestionnaire
// ============================================================

require_once 'includes/config.php';

$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email        = trim($_POST['email'] ?? '');
    $mot_de_passe = $_POST['mot_de_passe'] ?? '';

    if (!$email || !$mot_de_passe) {
        $erreur = 'Veuillez remplir tous les champs.';
    } else {

        // Vérifie d'abord dans la table gestionnaire
        $stmt = $pdo->prepare('SELECT * FROM gestionnaire WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            session_regenerate_id(true);
            // Connexion gestionnaire
            $_SESSION['user'] = [
                'id'    => $user['id_gestionnaire'],
                'nom'   => $user['nom'],
                'prenom'=> $user['prenom'],
                'email' => $user['email'],
                'role'  => 'gestionnaire'
            ];
            header('Location: ' . BASE_URL . '/gestionnaire/dashboard.php');
            exit;
        }

        // Vérifie ensuite dans la table commercant
        $stmt = $pdo->prepare('SELECT * FROM commercant WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
            session_regenerate_id(true);
            // Connexion commerçant
            $_SESSION['user'] = [
                'id'           => $user['id_commercant'],
                'nom'          => $user['nom'],
                'prenom'       => $user['prenom'],
                'email'        => $user['email'],
                'nom_boutique' => $user['nom_boutique'],
                'role'         => 'commercant'
            ];
            header('Location: ' . BASE_URL . '/commercant/dashboard.php');
            exit;
        }

        $erreur = 'Email ou mot de passe incorrect.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Connexion — Marché Fermier</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css">
</head>
<body>

<?php require_once 'includes/navbar.php'; ?>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">

      <h2 class="mb-4 text-center">Se connecter</h2>

      <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($erreur) ?></div>
      <?php endif; ?>

      <form method="POST"><?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Email *</label>
          <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
        </div>

        <div class="mb-3">
          <label class="form-label">Mot de passe *</label>
          <input type="password" name="mot_de_passe" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success w-100">Se connecter</button>
        <p class="text-center mt-3">Pas encore de compte ? <a href="<?= BASE_URL ?>/inscription.php">S'inscrire</a></p>
      </form>

    </div>
  </div>
</div>

<?php require_once 'includes/footer.php'; ?>
