<?php
require_once 'config.php';

// Détruire la session
session_destroy();

// Rediriger vers l'accueil avec un message
session_start();
$_SESSION['message'] = "Vous avez été déconnecté avec succès";
header('Location: index.php');
exit();
?>
