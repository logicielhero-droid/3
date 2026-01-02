<?php
// =============================================
// FICHIER DE CONFIGURATION - CONNEXION BDD
// =============================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'sitemusique');
define('DB_USER', 'root');
define('DB_PASS', '');

// Connexion à la base de données
try {
    $pdo = new PDO("mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4", DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // Si la base de données n'existe pas (Code 1049), proposer l'installation
    if ($e->getCode() == 1049 || strpos($e->getMessage(), 'Unknown database') !== false) {
        die("<div style='font-family:sans-serif; text-align:center; padding:50px; color:#333;'>
                <h1 style='color:#e74c3c;'>⚠️ Base de données manquante</h1>
                <p style='font-size:1.2rem;'>La base de données '" . DB_NAME . "' n'existe pas encore.</p>
                <p><a href='setup_db.php' style='background:#3498db; color:white; padding:15px 25px; text-decoration:none; border-radius:5px; font-weight:bold;'>Cliquez ici pour installer la base de données</a></p>
             </div>");
    }
    die("<h1 style='color:#e74c3c;'>Erreur de connexion</h1><p>" . $e->getMessage() . "</p>");
}

// Démarrage de la session
session_start();

// Variables globales
define('SITE_URL', 'http://localhost/sitemusique/');
define('SITE_NAME', 'sitemusique');

// Fonctions utiles
function estConnecte() {
    return isset($_SESSION['utilisateur_id']);
}

function estAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($url) {
    header("Location: " . $url);
    exit();
}

function clean($data) {
    return htmlspecialchars(trim($data));
}

function debug($var) {
    echo '<pre>';
    print_r($var);
    echo '</pre>';
}
?>
