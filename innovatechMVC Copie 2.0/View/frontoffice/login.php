<?php
session_start();
include '../../Controller/UtilisateurC.php';

$message = "";

if (isset($_POST['email']) && isset($_POST['password'])) {
    $userC = new UtilisateurC();
    // 1. Vérification login/mdp classique
    $user = $userC->connexionUser($_POST['email'], $_POST['password']);

    // Dans View/frontoffice/login.php
    if ($user) {
        $_SESSION['id'] = $user['id_utilisateur'];
        $_SESSION['pseudo'] = isset($user['pseudo']) ? $user['pseudo'] : $user['prenom'];
        
        // --- AJOUTER CETTE LIGNE ---
        // On stocke le nom du fichier avatar en session
        $_SESSION['avatar'] = isset($user['avatar']) ? $user['avatar'] : null; 

        // Gestion du rôle (Admin/User)
        if ($userC->estAdmin($user['id_utilisateur'])) {
            $_SESSION['role'] = 'admin';
        } else {
            $_SESSION['role'] = 'user';
        }

        header('Location: index.php'); 
        exit();
        } else {
            $message = "Email ou mot de passe incorrect";
        }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - InnovaTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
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
        #error-msg { margin-bottom: 1rem; text-align: center;}
    </style>
</head>
<body>
    <?php include 'partials/header.php'; ?>

    <!-- ... (Code PHP inchangé au début) ... -->

    <div class="auth-container">
        <div class="glass-card glow-border" style="padding: 3rem; width: 100%; max-width: 400px;">
            <h2 class="glow-text" style="text-align: center; margin-bottom: 2rem;">Connexion</h2>
            
            <!-- Affichage de l'erreur PHP (Connexion échouée) -->
            <div style="text-align:center; margin-bottom:1rem;">
                <?php if($message) echo '<span class="error-text" style="font-size:1rem;">'.$message.'</span>'; ?>
            </div>

            <form id="authForm" action="" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" class="form-control">
                    <!-- Zone d'erreur JS pour l'email -->
                    <span id="error-email" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control">
                    <!-- Zone d'erreur JS pour le mot de passe -->
                    <span id="error-password" class="error-text"></span>
                </div>

                <button type="submit" class="cta-button hover-glow" style="width: 100%; border:none; cursor:pointer;">Se connecter</button>
            </form>
            
            <p style="text-align: center; margin-top: 1.5rem;">
                Pas de compte ? <a href="register.php" style="color: hsl(var(--primary));">S'inscrire</a>
            </p>
        </div>
    </div>
    <!-- ... (Fin du fichier) ... -->

    <script src="js/validation.js"></script>
</body>
</html>