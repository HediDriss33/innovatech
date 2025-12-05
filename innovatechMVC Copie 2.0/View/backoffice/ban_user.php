<?php
session_start();
include '../../Controller/UtilisateurC.php';

// Sécurité : Seul l'admin peut bannir
if (isset($_GET['id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $userC = new UtilisateurC();
    $userC->bannirJoueur($_GET['id']);
}

// Retour au dashboard
header('Location: admin.php#liste-joueurs');
exit();
?>