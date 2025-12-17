<?php
session_start();
// Détruit toutes les variables de session
session_unset();
// Détruit la session
session_destroy();
// Redirige vers la page d'accueil ou de connexion
header('Location: ' . $BASE_URL_ROOT . 'index.php');
exit();
?>