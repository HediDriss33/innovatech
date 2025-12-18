<?php
require_once __DIR__ . '/../config.php';

class UtilisateurC {

    // --- INSCRIPTION ---
    public function ajouterJoueur($utilisateur) {
        $sql1 = "INSERT INTO utilisateur (nom, prenom, email, mot_de_pass, date_inscription, is_banned) 
                 VALUES (:nom, :prenom, :email, :mdp, NOW(), 0)";
        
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

            $lastId = $db->lastInsertId();

            // 2. Insertion dans la table Joueur
            $sql2 = "INSERT INTO joueur (id_utilisateur, pseudo, niveau) VALUES (:id, :pseudo, 1)";
            $query2 = $db->prepare($sql2);
            $query2->execute([
                'id' => $lastId,
                'pseudo' => $utilisateur->getPseudo()
            ]);
            
            return $lastId; 

        } catch (Exception $e) {
            echo 'Erreur: ' . $e->getMessage();
            return false;
        }
    }

    // --- CONNEXION ---
    public function connexionUser($email, $password) {
        // u.* récupère aussi is_banned
        $sql = "SELECT u.*, j.pseudo, j.avatar 
                FROM utilisateur u 
                LEFT JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE u.email = :email";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['email' => $email]);
            $user = $query->fetch();

            if ($user && password_verify($password, $user['mot_de_pass'])) {
                return $user;
            } else {
                return false;
            }
        } catch (Exception $e) {
            echo 'Erreur: ' . $e->getMessage();
        }
    }

    // --- ADMIN CHECK ---
    public function estAdmin($id_utilisateur) {
        $sql = "SELECT * FROM admin WHERE id_utilisateur = :id";
        $db = Config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['id' => $id_utilisateur]);
            return $query->fetch(); 
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // --- STATISTIQUES ---

    public function countJoueurs() {
        $sql = "SELECT COUNT(*) as total FROM joueur";
        $db = Config::getConnexion();
        $req = $db->query($sql);
        return $req->fetch()['total'];
    }

    // [NOUVEAU] Compter les bannis
    public function countBannedUsers() {
        $sql = "SELECT COUNT(*) as total FROM utilisateur WHERE is_banned = 1";
        $db = Config::getConnexion();
        $req = $db->query($sql);
        return $req->fetch()['total'];
    }

    // --- LECTURE (READ) ---

    // [MODIFIÉ] Ajout de u.is_banned
    public function afficherJoueurs() {
        $sql = "SELECT u.id_utilisateur, u.email, u.date_inscription, u.is_banned, j.pseudo, j.niveau 
                FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur
                ORDER BY u.date_inscription DESC";
        $db = Config::getConnexion();
        return $db->query($sql)->fetchAll();
    }

    // [MODIFIÉ] Ajout de u.is_banned
    public function rechercherJoueurs($type, $valeur) {
        $db = Config::getConnexion();
        
        $allowed = array('pseudo', 'email', 'niveau');
        if (!in_array($type, $allowed)) {
            $type = 'pseudo'; 
        }
        
        $prefix = ($type == 'email') ? 'u.' : 'j.';
        
        $sql = "SELECT u.id_utilisateur, u.email, u.date_inscription, u.is_banned, j.pseudo, j.niveau 
                FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE " . $prefix . $type . " LIKE :valeur
                ORDER BY u.date_inscription DESC";
        try {
            $req = $db->prepare($sql);
            $req->execute(['valeur' => '%' . $valeur . '%']); 
            return $req->fetchAll();
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // --- RECUPERATION UNIQUE ---
    public function recupererJoueur($id) {
        $sql = "SELECT u.*, j.pseudo, j.niveau, j.bio, j.avatar 
                FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE u.id_utilisateur = :id";
        
        $db = Config::getConnexion();
        $req = $db->prepare($sql);
        $req->execute(['id' => $id]);
        return $req->fetch();
    }

    public function recupererUtilisateurParEmail($email) {
        $sql = "SELECT u.*, j.avatar, j.pseudo 
                FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE u.email = :email";
        $db = Config::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->execute(['email' => $email]);
            return $req->fetch();
        } catch (Exception $e) {
            return null;
        }
    }

    // --- MODIFICATION (UPDATE) ---

    public function modifierJoueur($id, $email, $pseudo, $password = null) {
        $db = Config::getConnexion();
        try {
            $sql1 = "UPDATE utilisateur SET email = :email WHERE id_utilisateur = :id";
            $req1 = $db->prepare($sql1);
            $req1->execute(['email' => $email, 'id' => $id]);

            if (!empty($password)) {
                $mdp_hache = password_hash($password, PASSWORD_DEFAULT);
                $sqlMdp = "UPDATE utilisateur SET mot_de_pass = :mdp WHERE id_utilisateur = :id";
                $reqMdp = $db->prepare($sqlMdp);
                $reqMdp->execute(['mdp' => $mdp_hache, 'id' => $id]);
            }

            $sql2 = "UPDATE joueur SET pseudo = :pseudo WHERE id_utilisateur = :id";
            $req2 = $db->prepare($sql2);
            $req2->execute(['pseudo' => $pseudo, 'id' => $id]);

        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    public function miseAJourProfil($id, $nom, $prenom, $email, $pseudo, $bio, $avatar = null) {
        $db = Config::getConnexion();
        try {
            $sql1 = "UPDATE utilisateur SET nom = :nom, prenom = :prenom, email = :email WHERE id_utilisateur = :id";
            $req1 = $db->prepare($sql1);
            $req1->execute([
                'nom' => $nom,
                'prenom' => $prenom,
                'email' => $email,
                'id' => $id
            ]);

            if ($avatar) {
                $sql2 = "UPDATE joueur SET pseudo = :pseudo, bio = :bio, avatar = :avatar WHERE id_utilisateur = :id";
                $req2 = $db->prepare($sql2);
                $req2->execute([
                    'pseudo' => $pseudo,
                    'bio' => $bio,
                    'avatar' => $avatar,
                    'id' => $id
                ]);
                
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

            if (session_status() === PHP_SESSION_NONE) session_start();
            $_SESSION['pseudo'] = $pseudo;

        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // --- BANISSEMENT ---

    // [REMPLACÉ] Fonction précise avec état (0 ou 1)
    public function bannirUtilisateur($id, $etat) {
        $sql = "UPDATE utilisateur SET is_banned = :etat WHERE id_utilisateur = :id";
        $db = Config::getConnexion();
        try {
            $req = $db->prepare($sql);
            $req->execute(array('etat' => $etat, 'id' => $id));
        } catch (Exception $e) {
            die('Erreur: ' . $e->getMessage());
        }
    }

    // --- SUPPRESSION ---
    public function supprimerJoueur($id) {
        $sql = "DELETE FROM utilisateur WHERE id_utilisateur = :id";
        $db = Config::getConnexion();
        $req = $db->prepare($sql);
        $req->execute(['id' => $id]);
    }

    // --- TOKENS (MDP OUBLIÉ) ---
    public function recupererToken($email) {
        $db = Config::getConnexion();
        
        $sqlCheck = "SELECT id_utilisateur FROM utilisateur WHERE email = :email";
        $reqCheck = $db->prepare($sqlCheck);
        $reqCheck->execute(['email' => $email]);
        
        if ($reqCheck->rowCount() > 0) {
            $token = bin2hex(openssl_random_pseudo_bytes(32));
            $sql = "UPDATE utilisateur SET token = :token, token_expire = DATE_ADD(NOW(), INTERVAL 1 HOUR) WHERE email = :email";
            $req = $db->prepare($sql);
            $req->execute(['token' => $token, 'email' => $email]);

            return $token;
        }
        return false;
    }

    public function verifierToken($token) {
        $db = Config::getConnexion();
        $sql = "SELECT * FROM utilisateur WHERE token = :token AND token_expire > NOW()";
        $req = $db->prepare($sql);
        $req->execute(['token' => $token]);
        return $req->fetch();
    }

    public function resetPassword($token, $password) {
        $db = Config::getConnexion();
        $mdp_hache = password_hash($password, PASSWORD_DEFAULT);
        
        $sql = "UPDATE utilisateur SET mot_de_pass = :mdp, token = NULL, token_expire = NULL WHERE token = :token";
        $req = $db->prepare($sql);
        $req->execute(['mdp' => $mdp_hache, 'token' => $token]);
    }

}
?>