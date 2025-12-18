<?php
session_start();
include '../../Controller/UtilisateurC.php';

// Sécurité Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../frontoffice/login.php');
    exit();
}

if (isset($_GET['id']) && isset($_GET['etat'])) {
    $userC = new UtilisateurC();
    $userC->bannirUtilisateur($_GET['id'], $_GET['etat']);
}

header('Location: admin.php');
exit();
?>