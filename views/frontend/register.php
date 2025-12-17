<?php
// Les variables globales sont généralement définies dans l'index principal (routeur).
// Nous nous assurons ici qu'elles existent pour éviter les erreurs d'affichage si le contrôleur
// n'a pas inclus la vue directement (bien que ce soit déconseillé).
$BASE_URL_ROOT = $BASE_URL_ROOT ?? '/innova_tech/'; // Remplacez par votre chemin réel si différent
$error = $error ?? null; // La variable d'erreur vient du contrôleur (UtilisateurC->register())
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - InnovaTech</title>
    <link rel="stylesheet" href="views/frontend/style.css">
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
            <form id="authForm" action="<?php echo $BASE_URL_ROOT; ?>index.php?entity=user&action=register" method="POST">
                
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