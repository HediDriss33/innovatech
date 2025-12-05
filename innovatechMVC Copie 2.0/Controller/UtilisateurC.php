<?php
require_once __DIR__ . '/../config.php';

class UtilisateurC {

    public function ajouterJoueur($utilisateur) {
    $sql1 = "INSERT INTO utilisateur (nom, prenom, email, mot_de_pass, date_inscription) 
             VALUES (:nom, :prenom, :email, :mdp, NOW())";
    
    $db = Config::getConnexion();
    try {
        // 1. Insertion dans la table Utilisateur
        $query1 = $db->prepare($sql1);
        $query1->execute([
            'nom' => $utilisateur->getNom(),
            'prenom' => $utilisateur->getPrenom(),
            'email' => $utilisateur->getEmail(),
            'mdp' => $utilisateur->getPassword()
        ]);

        // Récupérer l'ID généré
        $lastId = $db->lastInsertId();

        // 2. Insertion dans la table Joueur
        $sql2 = "INSERT INTO joueur (id_utilisateur, pseudo, niveau) VALUES (:id, :pseudo, 1)";
        $query2 = $db->prepare($sql2);
        $query2->execute([
            'id' => $lastId,
            'pseudo' => $utilisateur->getPseudo()
        ]);
        
        // --- MODIFICATION ICI : On retourne l'ID pour l'auto-login ---
        return $lastId; 

    } catch (Exception $e) {
        echo 'Erreur: ' . $e->getMessage();
        return false;
    }
}

    public function connexionUser($email, $password) {
        $sql = "SELECT u.*, j.pseudo, j.avatar 
                FROM utilisateur u 
                LEFT JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE u.email = :email";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['email' => $email]);
            $user = $query->fetch();

            // Vérification du mot de passe haché
            if ($user && password_verify($password, $user['mot_de_pass'])) {
                return $user;
            } else {
                return false;
            }
        } catch (Exception $e) {
            echo 'Erreur: ' . $e->getMessage();
        }
    }
    // Vérifie si un utilisateur est un Admin
    public function estAdmin($id_utilisateur) {
        $sql = "SELECT * FROM admin WHERE id_utilisateur = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id_utilisateur]);
            return $query->fetch(); // Retourne le tableau si trouvé, ou false
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // --- CRUD POUR LE BACKOFFICE ---

    // 1. COMPTER les joueurs (Pour l'affichage au milieu)
    public function countJoueurs() {
        $sql = "SELECT COUNT(*) as total FROM joueur";
        $db = Config::getConnexion();
        $req = $db->query($sql);
        return $req->fetch()['total'];
    }
    // Modifie cette fonction existante pour ajouter u.is_banned
    public function afficherJoueurs() {
        // Ajout de u.is_banned dans le SELECT
        $sql = "SELECT u.id_utilisateur, u.email, u.date_inscription, u.is_banned, j.pseudo, j.niveau 
                FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur
                ORDER BY u.date_inscription DESC";
        $db = Config::getConnexion();
        return $db->query($sql)->fetchAll();
    }

    // 3. RÉCUPÉRER un seul joueur (Pour la modification)
    public function recupererJoueur($id) {
        // On ajoute j.niveau, j.bio et j.avatar à la liste des champs à récupérer
        $sql = "SELECT u.*, j.pseudo, j.niveau, j.bio, j.avatar 
                FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE u.id_utilisateur = :id";
        
        $db = Config::getConnexion();
        $req = $db->prepare($sql);
        $req->execute(['id' => $id]);
        return $req->fetch();
    }

    // 4. MODIFIER un joueur
     public function modifierJoueur($id, $email, $pseudo, $password = null) {
        $db = Config::getConnexion();
        try {
            // 1. Update Email
            $sql1 = "UPDATE utilisateur SET email = :email WHERE id_utilisateur = :id";
            $req1 = $db->prepare($sql1);
            $req1->execute(['email' => $email, 'id' => $id]);

            // 2. Update Password (Seulement si rempli)
            if (!empty($password)) {
                $mdp_hache = password_hash($password, PASSWORD_DEFAULT);
                $sqlMdp = "UPDATE utilisateur SET mot_de_pass = :mdp WHERE id_utilisateur = :id";
                $reqMdp = $db->prepare($sqlMdp);
                $reqMdp->execute(['mdp' => $mdp_hache, 'id' => $id]);
            }

            // 3. Update Pseudo (Table Joueur)
            $sql2 = "UPDATE joueur SET pseudo = :pseudo WHERE id_utilisateur = :id";
            $req2 = $db->prepare($sql2);
            $req2->execute(['pseudo' => $pseudo, 'id' => $id]);

        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // 5. SUPPRIMER un joueur
    public function supprimerJoueur($id) {
        $sql = "DELETE FROM utilisateur WHERE id_utilisateur = :id";
        $db = Config::getConnexion();
        $req = $db->prepare($sql);
        $req->execute(['id' => $id]);
    }
    // Dans Controller/UtilisateurC.php

    // METTRE À JOUR LE PROFIL COMPLET (Utilisateur + Joueur)et (Avec Email ajouté)
    public function miseAJourProfil($id, $nom, $prenom, $email, $pseudo, $bio, $avatar = null) {
        $db = Config::getConnexion();
        try {
            // 1. Update Table Utilisateur (Nom, Prénom ET EMAIL)
            $sql1 = "UPDATE utilisateur SET nom = :nom, prenom = :prenom, email = :email WHERE id_utilisateur = :id";
            $req1 = $db->prepare($sql1);
            $req1->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email, // <-- Ajout ici
                'id' => $id
            ]);

            // 2. Update Table Joueur (Pseudo, Bio, Avatar)
            if ($avatar) {
                $sql2 = "UPDATE joueur SET pseudo = :pseudo, bio = :bio, avatar = :avatar WHERE id_utilisateur = :id";
                $req2 = $db->prepare($sql2);
                $req2->execute([
                    'pseudo' => $pseudo,
                    'bio' => $bio,
                    'avatar' => $avatar,
                    'id' => $id
                ]);
                
                // Mise à jour session avatar
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['avatar'] = $avatar;
                
            } else {
                $sql2 = "UPDATE joueur SET pseudo = :pseudo, bio = :bio WHERE id_utilisateur = :id";
                $req2 = $db->prepare($sql2);
                $req2->execute([
                    'pseudo' => $pseudo,
                    'bio' => $bio,
                    'id' => $id
                ]);
            }

            // Mise à jour session pseudo
            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['pseudo'] = $pseudo;

        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }
    // RECHERCHER des joueurs avec filtre
    public function rechercherJoueurs($type, $valeur) {
        $db = Config::getConnexion();
        
        // On sécurise le nom de la colonne pour éviter les injections SQL
        $allowed = array('pseudo', 'email', 'niveau');
        if (!in_array($type, $allowed)) {
            $type = 'pseudo'; // Par défaut
        }
        // On détermine le préfixe de la table (u. pour email, j. pour le reste)
        $prefix = ($type == 'email') ? 'u.' : 'j.';
        
        $sql = "SELECT u.id_utilisateur, u.email, u.date_inscription, j.pseudo, j.niveau 
                FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE " . $prefix . $type . " LIKE :valeur
                ORDER BY u.date_inscription DESC";
        try {
            $req = $db->prepare($sql);
            $req->execute(['valeur' => '%' . $valeur . '%']); // Le % permet la recherche partielle
            return $req->fetchAll();
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }
    // 1. Vérifier l'email et enregistrer le token
    public function updateToken($email, $token) {
        $db = Config::getConnexion();
        // Le token expire dans 1 heure
        $sql = "UPDATE utilisateur SET token = :token, token_expire = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = :email";
        $req = $db->prepare($sql);
        $req->execute(['token' => $token, 'email' => $email]);
        return $req->rowCount(); // Retourne 1 si l'email existe et a été mis à jour
    }

    // 2. Vérifier si le token est valide (existe et pas expiré)
    public function verifierToken($token) {
        $db = Config::getConnexion();
        $sql = "SELECT * FROM utilisateur WHERE token = :token AND token_expire > NOW()";
        $req = $db->prepare($sql);
        $req->execute(['token' => $token]);
        return $req->fetch();
    }

    // 3. Changer le mot de passe avec le token
    public function resetPassword($token, $password) {
        $db = Config::getConnexion();
        $mdp_hache = password_hash($password, PASSWORD_DEFAULT);
        
        // On met à jour le mdp et on vide le token pour qu'il ne soit plus utilisable
        $sql = "UPDATE utilisateur SET mot_de_pass = :mdp, token = NULL, token_expire = NULL WHERE token = :token";
        $req = $db->prepare($sql);
        $req->execute(['mdp' => $mdp_hache, 'token' => $token]);
    }
    public function recupererToken($email) {
        $db = Config::getConnexion();
        
        // 1. Vérifier si l'email existe
        $sqlCheck = "SELECT id_utilisateur FROM utilisateur WHERE email = :email";
        $reqCheck = $db->prepare($sqlCheck);
        $reqCheck->execute(['email' => $email]);
        
        if ($reqCheck->rowCount() > 0) {
            // 2. Générer le token ici (car ta fonction updateToken attendait qu'on lui donne)
            $token = bin2hex(openssl_random_pseudo_bytes(32));
            
            // 3. Mise à jour avec TES noms de colonnes (token, token_expire)
            $sql = "UPDATE utilisateur SET token = :token, token_expire = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = :email";
            $req = $db->prepare($sql);
            $req->execute(['token' => $token, 'email' => $email]);

            return $token; // On retourne le token pour l'envoi par mail
        }
        return false;
    }
    // --- GESTION DU BANISSEMENT ---
    public function bannirJoueur($id) {
        $db = Config::getConnexion();
        
        // On inverse l'état : 
        // Si is_banned = 0, il devient 1. 
        // Si is_banned = 1, il devient 0 (Déban).
        $sql = "UPDATE utilisateur SET is_banned = 1 - is_banned WHERE id_utilisateur = :id";
        
        $req = $db->prepare($sql);
        $req->execute(['id' => $id]);
    }
}

?>
