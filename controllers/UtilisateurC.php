<?php
declare(strict_types=1); // Assurez-vous d'avoir ceci pour la cohérence
namespace controllers;
use \PDO;
use \Exception;
// L'erreur est résolue en s'assurant qu'il n'y a rien entre 'namespace controllers;'
// et 'class UtilisateurC {' SAUF des lignes blanches, et que la balise <?php n'est pas fermée.

class UtilisateurC {
    private \PDO $pdo;
    private string $project_root_path;

    public function __construct(\PDO $pdo, string $project_root_path) {
        $this->pdo = $pdo;
        $this->project_root_path = $project_root_path;
        if (session_status() === PHP_SESSION_NONE) { session_start(); }
    }
// NOUVELLE MÉTHODE INDEX (Point d'entrée par défaut)
// Nouveau code (Corrige la boucle)
public function index(): void {
        $this->home();
    }
    public function home(): void {
    require_once $this->project_root_path . '/views/frontend/index.php';

}
      }
    // --- LOGIQUE DE CONNEXION ---
    public function login(?string $message = null): void 
    {
        global $BASE_URL_ROOT; 

        // 0. VÉRIFICATION DE CONNEXION EXISTANTE
        if (isset($_SESSION['id'])) {
            header('Location: ' . $BASE_URL_ROOT . 'index.php?entity=event&action=list'); 
            exit();
        }

        // 1. LOGIQUE DE CONNEXION PHP (POST)
        if (isset($_POST['email']) && isset($_POST['password'])) {
            
            $user = $this->connexionUser($_POST['email'], $_POST['password']);
            
            if ($user) {
                if ($user['is_banned'] == 1) {
                    $message = "Votre compte a été suspendu par un administrateur !";
                } 
                else {
                    $_SESSION['id'] = $user['id_utilisateur'];
                    $_SESSION['pseudo'] = isset($user['pseudo']) ? $user['pseudo'] : $user['prenom'];
                    $_SESSION['avatar'] = isset($user['avatar']) ? $user['avatar'] : null;

                    if ($this->estAdmin($user['id_utilisateur'])) {
                        $_SESSION['role'] = 'admin';
                    } else {
                        $_SESSION['role'] = 'user';
                    }

                    // Redirection réussie
                    header('Location: ' . $BASE_URL_ROOT . 'index.php?entity=event&action=list'); 
                    exit();
                }
            } else {
                $message = "Email ou mot de passe incorrect";
            }
        }
        $ROOT_PATH_INCLUDE = $this->project_root_path;
        // 2. CHARGEMENT DE LA VUE
        $view_path = $this->project_root_path 
            . DIRECTORY_SEPARATOR . 'views' 
            . DIRECTORY_SEPARATOR . 'frontend' 
            . DIRECTORY_SEPARATOR . 'login.php'; 
        
        // La variable $message est transmise à la vue
        require_once $view_path;
    } // <-- Fermeture propre de login()
    public function viewProfile(): void 
    {
        global $BASE_URL, $BASE_URL_ROOT;
        
        // Sécurité 1 : Si pas connecté, direction Login (Utilise la route cohérente)
        if (!isset($_SESSION['id'])) {
            // REDIRECTION CORRIGÉE vers l'action de login du routeur
            header('Location: ' . $BASE_URL_ROOT . 'index.php?entity=user&action=login'); 
            exit();
        }

        // Sécurité 2 : Si c'est un ADMIN, il n'a rien à faire ici -> Direction Dashboard (Utilise la route cohérente)
        if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
            // REDIRECTION CORRIGÉE vers l'action de dashboard du routeur
            header('Location: ' . $BASE_URL_ROOT . 'index.php?entity=admin&action=dashboard'); 
            exit();
        }

        // 1. Instancier pour récupérer les données
        $joueur = $this->recupererJoueur($_SESSION['id']); 

        // ⚠️ AJOUT DE CONTRÔLE DE SÉCURITÉ : Empêche un écran blanc si l'utilisateur DB n'existe plus
        if (!$joueur) {
             // Détruit la session invalide et redirige vers la connexion
            session_destroy();
            header('Location: ' . $BASE_URL_ROOT . 'index.php?entity=user&action=login&message=Compte introuvable');
            exit();
        }
        
        // 2. Définition des variables pour la Vue
        // Assurez-vous que $BASE_URL est bien définie dans votre config
        $avatarPath = !empty($joueur['avatar']) 
            ? $BASE_URL . "uploads/" . $joueur['avatar'] 
            : "https://via.placeholder.com/150/000000/FFFFFF/?text=User";

        // Bio
        $bioText = !empty($joueur['bio']) ? $joueur['bio'] : "Aucune bio renseignée. Prêt à jouer !";
        
        // 3. Définir le chemin de la Vue (Ajout de $ROOT_PATH_INCLUDE pour la vue)
        $ROOT_PATH_INCLUDE = $this->project_root_path; // Nécessaire si votre vue inclut d'autres fichiers via ce chemin
        
        $view_path = $this->project_root_path 
            . DIRECTORY_SEPARATOR . 'views' 
            . DIRECTORY_SEPARATOR . 'frontend' 
            . DIRECTORY_SEPARATOR . 'profile.php'; 

        // 4. Inclure la Vue
        // La vue aura accès à $joueur, $avatarPath, $bioText, $BASE_URL, $ROOT_PATH_INCLUDE, etc.
        require_once $view_path;
    }
    
    public function ajouterJoueur($utilisateur) {
        $sql1 = "INSERT INTO utilisateur (nom, prenom, email, mot_de_pass, date_inscription, is_banned) 
                 VALUES (:nom, :prenom, :email, :mdp, NOW(), 0)";
        
        $db = $this->pdo;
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
        $db = $this->pdo;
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
// Fichier : controllers/UtilisateurC.php

// Ajoutez cette méthode à votre classe UtilisateurC
public function register(): void {
    global $BASE_URL_ROOT, $project_root_path; 
    $error = "";

    // 1. LOGIQUE DE TRAITEMENT POST DU FORMULAIRE D'INSCRIPTION
    if (isset($_POST['nom']) && isset($_POST['password'])) {
        // Validation basique
        if (!empty($_POST['nom']) && !empty($_POST['email']) && !empty($_POST['pseudo']) && !empty($_POST['password'])) {
            
            $mdp = password_hash($_POST['password'], PASSWORD_DEFAULT);
            
            // NOTE IMPORTANTE : Utilisateur doit être accessible (via Autoloader ou use)
            // Si la classe Utilisateur est dans models/, vous devez utiliser 'models\Utilisateur'
            $user = new \models\Utilisateur( 
                $_POST['nom'],
                $_POST['prenom'],
                $_POST['email'],
                $mdp,
                $_POST['pseudo']
            );

            // Appel de la méthode d'insertion du joueur
            $newUserId = $this->ajouterJoueur($user); // $this car c'est une méthode interne

            if ($newUserId) {
                // Création des sessions pour l'auto-login
                if (session_status() === PHP_SESSION_NONE) session_start();
                $_SESSION['id'] = $newUserId;
                $_SESSION['pseudo'] = $_POST['pseudo'];
                $_SESSION['role'] = 'user'; 

                // Redirection vers l'ACCUEIL (Event List)
                header('Location: ' . $BASE_URL_ROOT . 'index.php?entity=user&action=profile');
                exit();
            } else {
                $error = "Erreur lors de l'inscription (Email peut-être déjà utilisé).";
            }

        } else {
            $error = "Veuillez remplir tous les champs.";
        }
    }
    
    // 2. CHARGEMENT DE LA VUE D'INSCRIPTION
    $ROOT_PATH_INCLUDE = $project_root_path; // Nécessaire pour les includes dans la vue
    
    $view_path = $project_root_path 
        . DIRECTORY_SEPARATOR . 'views' 
        . DIRECTORY_SEPARATOR . 'frontend' 
        . DIRECTORY_SEPARATOR . 'register.php'; // Ce fichier doit contenir VOTRE HTML

    // La variable $error est transmise à la vue
    require_once $view_path;
}
// controllers/UtilisateurC.php

public function logout(): void {
    global $BASE_URL_ROOT;
    session_unset();
    session_destroy();
    header('Location: ' . $BASE_URL_ROOT . 'index.php');
    exit();
    // --- RECUPERATION UNIQUE ---
    public function recupererJoueur($id) {
        $sql = "SELECT u.*, j.pseudo, j.niveau, j.bio, j.avatar 
                FROM utilisateur u 
                JOIN joueur j ON u.id_utilisateur = j.id_utilisateur 
                WHERE u.id_utilisateur = :id";
        
        $db = $this->pdo;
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
}
?>