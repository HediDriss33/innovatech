<?php
include(__DIR__ . '/../../Controller/JeuC.php');

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    $jeuC = new JeuC();
    $jeuC->deleteJeu($id);
    
    header('Location: listJeux.php');
    exit;
} else {
    header('Location: listJeux.php'); 
    exit;
}
?>