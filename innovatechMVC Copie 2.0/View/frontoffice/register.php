<?php
// On démarre la session (important pour l'auto-login)
session_start();
include '../../Model/Utilisateur.php';
include '../../Controller/UtilisateurC.php';

$error = "";

if (isset($_POST['nom']) && isset($_POST['password'])) {
    if (!empty($_POST['nom']) && !empty($_POST['email'])) {
        
        // Hachage du mot de passe
        $mdp = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        $user = new Utilisateur(
            $_POST['nom'],
            $_POST['prenom'],
            $_POST['email'],
            $mdp,
            $_POST['pseudo']
        );

        $userC = new UtilisateurC();
        
        // On récupère l'ID retourné par la fonction
        $newUserId = $userC->ajouterJoueur($user);

        if ($newUserId) {
            // --- AUTO-LOGIN ---
            // On crée les variables de session immédiatement
            $_SESSION['id'] = $newUserId;
            $_SESSION['pseudo'] = $_POST['pseudo'];
            $_SESSION['role'] = 'user'; // Par défaut, un nouvel inscrit est un 'user'

            // Redirection vers l'ACCUEIL (et non login)
            header('Location: index.php');
            exit();
        } else {
            $error = "Erreur lors de l'inscription.";
        }

    } else {
        $error = "Informations manquantes";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - InnovaTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Ajustements spécifiques pour le formulaire */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .form-group { margin-bottom: 1.5rem; text-align: left;}
        .form-group label { display: block; margin-bottom: 0.5rem; color: hsl(var(--primary)); }
        .form-control {
            width: 100%;
            padding: 0.8rem;
            background: hsl(var(--input) / 0.5);
            border: 1px solid hsl(var(--border));
            color: white;
            border-radius: var(--radius);
            outline: none;
        }
        .form-control:focus { border-color: hsl(var(--primary)); box-shadow: var(--shadow-neon); }
        #error-msg { margin-bottom: 1rem; text-align: center; font-weight: bold;}
    </style>
</head>
<body>
    
    <?php include 'partials/header.php'; ?>
    <!-- ... (Code PHP inchangé au début) ... -->
    <div class="auth-container">
        <div class="glass-card glow-border" style="padding: 3rem; width: 100%; max-width: 500px;">
            <h2 class="glow-text" style="text-align: center; margin-bottom: 2rem;">Créer un compte</h2>
            
            <!-- Note: Pas de required HTML5 -->
            <form id="authForm" action="" method="POST">
                
                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" id="nom" name="nom" class="form-control">
                    <!-- Zone d'erreur pour le nom -->
                    <span id="error-nom" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" id="prenom" name="prenom" class="form-control">
                    <!-- Zone d'erreur pour le prénom -->
                    <span id="error-prenom" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="pseudo">Pseudo (Gamer Tag)</label>
                    <input type="text" id="pseudo" name="pseudo" class="form-control">
                    <!-- Zone d'erreur pour le pseudo -->
                    <span id="error-pseudo" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" class="form-control">
                    <!-- Zone d'erreur pour l'email -->
                    <span id="error-email" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control">
                    <!-- Zone d'erreur pour le mot de passe -->
                    <span id="error-password" class="error-text"></span>
                </div>

                <button type="submit" class="cta-button hover-glow" style="width: 100%; border:none; cursor:pointer;">S'inscrire</button>
            </form>
            
            <p style="text-align: center; margin-top: 1.5rem;">
                Déjà un compte ? <a href="login.php" style="color: hsl(var(--primary));">Connexion</a>
            </p>
        </div>
    </div>
    <!-- ... (Fin du fichier) ... -->

    

    <script src="js/validation.js"></script>
</body>
</html>