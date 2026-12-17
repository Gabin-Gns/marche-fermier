<?php
date_default_timezone_set('Europe/Paris');
// Ces formulaires attendent uniquement des champs simples, jamais des tableaux.
foreach ([$_GET, $_POST] as $fields) {
    foreach ($fields as $value) {
        if (!is_string($value)) {
            http_response_code(400); exit('Paramètre de formulaire invalide.');
        }
    }
}
// Configuration facultative, propre à votre installation (Laragon ou IONOS).
$settings = is_file(__DIR__ . '/config.local.php') ? require __DIR__ . '/config.local.php' : [];
$root = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$documentRoot = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'] ?? '') ?: ''), '/');
$autoBase = $documentRoot !== '' && strpos($root . '/', $documentRoot . '/') === 0 ? substr($root, strlen($documentRoot)) : '';
$autoBase = implode('/', array_map('rawurlencode', explode('/', $autoBase)));
define('BASE_URL', rtrim($settings['base_url'] ?? $autoBase, '/'));
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    ini_set('session.use_strict_mode', '1');
    session_start();
}
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
function csrf_field() { return '<input type="hidden" name="csrf" value="' . htmlspecialchars($_SESSION['csrf'], ENT_QUOTES, 'UTF-8') . '">'; }
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && (!is_string($_POST['csrf'] ?? null) || !hash_equals($_SESSION['csrf'], $_POST['csrf']))) {
    http_response_code(403); exit('Formulaire expiré. Rechargez la page puis réessayez.');
}
try {
    $pdo = new PDO('mysql:host=' . ($settings['db_host'] ?? 'localhost') . ';port=' . ($settings['db_port'] ?? 3306) . ';dbname=' . ($settings['db_name'] ?? 'marche_fermier') . ';charset=utf8mb4', $settings['db_user'] ?? 'root', $settings['db_pass'] ?? '', [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
    // CURDATE() et PHP doivent utiliser le même jour, y compris autour de minuit.
    $pdo->exec('SET time_zone = ' . $pdo->quote(date('P')));
} catch (PDOException $e) {
    error_log($e->getMessage()); http_response_code(503); exit('Le service est momentanément indisponible. Veuillez réessayer plus tard.');
}
