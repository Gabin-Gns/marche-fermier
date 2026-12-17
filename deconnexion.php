<?php
// ============================================================
// deconnexion.php
// Déconnexion et destruction de la session
// ============================================================
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ' . BASE_URL . '/index.php'); exit; }
$_SESSION = [];
if (ini_get('session.use_cookies')) { $c = session_get_cookie_params(); setcookie(session_name(), '', time()-42000, $c['path'], $c['domain'], $c['secure'], $c['httponly']); }
session_destroy(); // Détruit toutes les données de session
header('Location: ' . BASE_URL . '/index.php');
exit;