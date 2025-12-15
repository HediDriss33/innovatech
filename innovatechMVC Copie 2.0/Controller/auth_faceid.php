<?php
// Fichier : Controller/auth_faceid.php

session_start();
require_once 'UtilisateurC.php';

header('Content-Type: application/json');

// CORRECTION PHP 5.6 : On remplace '??' par 'isset ? :'
$action = isset($_POST['action']) ? $_POST['action'] : '';
$userC = new UtilisateurC();

try {
    if ($action === 'ajax_get_photo') {
        // --- ACTION 1 : Récupérer la photo ---
        
        // CORRECTION PHP 5.6
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        
        $db = Config::getConnexion();
        $sql = "SELECT u.*, j.avatar FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE u.email = :email";
        $req = $db->prepare($sql);
        $req->execute(array('email' => $email)); // array() est plus sûr en 5.6 que []
        $user = $req->fetch();

        if ($user) {
            // Si l'avatar est vide, on met default.png
            $photo = !empty($user['avatar']) ? $user['avatar'] : 'default.png';
            echo json_encode(array('success' => true, 'photo' => $photo));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Email introuvable.'));
        }

    } elseif ($action === 'login_with_face') {
        // --- ACTION 2 : Connecter l'utilisateur ---
        
        // CORRECTION PHP 5.6
        $email = isset($_POST['email']) ? $_POST['email'] : '';
        
        $db = Config::getConnexion();
        $sql = "SELECT u.*, j.avatar, j.pseudo FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE u.email = :email";
        $req = $db->prepare($sql);
        $req->execute(array('email' => $email));
        $user = $req->fetch();

        if ($user) {
            if ($user['is_banned'] == 1) {
                echo json_encode(array('success' => false, 'message' => '🚫 Compte suspendu/banni.'));
            } else {
                // Connexion OK (Code existant session...)
                $_SESSION['id'] = $user['id_utilisateur'];
                // ... etc
                echo json_encode(array('success' => true, 'redirect' => 'index.php'));
            }
        } else {
            echo json_encode(array('success' => false, 'message' => 'Utilisateur introuvable.'));
        }
            // Création de la session
            $_SESSION['id'] = $user['id_utilisateur'];
            $_SESSION['pseudo'] = $user['pseudo'];
            $_SESSION['avatar'] = $user['avatar'];
            
            // Vérification Admin
            if ($userC->estAdmin($user['id_utilisateur'])) {
                $_SESSION['role'] = 'admin';
            } else {
                $_SESSION['role'] = 'user';
            }

            echo json_encode(array('success' => true, 'redirect' => 'index.php'));
        } else {
            echo json_encode(array('success' => false, 'message' => 'Utilisateur introuvable.'));
        }
    } else {
        echo json_encode(array('success' => false, 'message' => 'Action inconnue'));
    }

} catch (Exception $e) {
    echo json_encode(array('success' => false, 'message' => 'Erreur Serveur: ' . $e->getMessage()));
}
?>