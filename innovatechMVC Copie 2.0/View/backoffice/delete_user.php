<?php
session_start();
include '../../Controller/UtilisateurC.php';

// Sécurité Admin
if (isset($_GET['id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    $userC = new UtilisateurC();
    $userC->supprimerJoueur($_GET['id']);
}

// Redirection immédiate vers le dashboard
header('Location: admin.php');
exit();
?>