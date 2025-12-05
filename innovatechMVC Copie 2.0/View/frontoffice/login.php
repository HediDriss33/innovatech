<?php
session_start();
include '../../Controller/UtilisateurC.php';

$message = "";

if (isset($_POST['email']) && isset($_POST['password'])) {
    
    // Note : La validation du Captcha se fait maintenant en JS avant l'envoi.
    // Si le formulaire arrive ici, c'est que le JS a validé le captcha.

    $userC = new UtilisateurC();
    $user = $userC->connexionUser($_POST['email'], $_POST['password']);

    if ($user) {
        $_SESSION['id'] = $user['id_utilisateur'];
        $_SESSION['pseudo'] = isset($user['pseudo']) ? $user['pseudo'] : $user['prenom'];
        $_SESSION['avatar'] = isset($user['avatar']) ? $user['avatar'] : null;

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
    <!-- FontAwesome pour l'icône refresh -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .error-text { color: #ff4444; font-size: 0.85rem; margin-top: 5px; display: block; font-weight: bold; }
        
        /* Style du Captcha */
        .captcha-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .captcha-preview {
            background-image: url('https://www.transparenttextures.com/patterns/dark-matter.png'); /* Fond bruité */
            background-color: #222;
            color: #00ff9d; /* Vert Néon */
            font-family: 'Courier New', monospace;
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 5px;
            padding: 10px 20px;
            border-radius: 5px;
            border: 1px solid #444;
            user-select: none; /* Empêche de copier le texte */
            text-decoration: line-through; /* Barre le texte pour le style */
            flex-grow: 1;
            text-align: center;
        }

        .refresh-btn {
            background: transparent;
            border: 1px solid #00ff9d;
            color: #00ff9d;
            padding: 10px;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s;
        }

        .refresh-btn:hover {
            background: rgba(0, 255, 157, 0.1);
            transform: rotate(180deg);
        }
    </style>
</head>
<body>

    <header class="glass-card glow-border" style="position:absolute;">
        <nav class="container">
            <a href="index.php" class="logo glow-text">InnovaTech</a>
        </nav>
    </header>

    <div class="auth-container" style="display:flex; justify-content:center; align-items:center; height:100vh;">
        <div class="glass-card glow-border" style="padding: 3rem; width: 100%; max-width: 400px;">
            <h2 class="glow-text" style="text-align: center; margin-bottom: 2rem;">Connexion</h2>
            
            <div style="text-align:center; margin-bottom:1rem;">
                <?php if($message) echo '<span style="color:#ff4444; font-weight:bold;">'.$message.'</span>'; ?>
            </div>

            <form id="authForm" action="" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="color:hsl(157 100% 50%); display:block; margin-bottom:5px;">Email</label>
                    <input type="text" id="email" name="email" class="form-control" style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
                    <span id="error-email" class="error-text"></span>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="color:hsl(157 100% 50%); display:block; margin-bottom:5px;">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
                    <span id="error-password" class="error-text"></span>
                </div>

                <!-- ZONE CAPTCHA JS -->
                <div style="margin-bottom: 1.5rem;">
                    <label style="color:hsl(157 100% 50%); display:block; margin-bottom:5px;">Vérification de sécurité</label>
                    
                    <!-- Affichage du code généré et bouton refresh -->
                    <div class="captcha-container">
                        <div id="captcha-preview" class="captcha-preview">Loading...</div>
                        <button type="button" class="refresh-btn" onclick="generateCaptcha()" title="Générer un nouveau code">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>

                    <input type="text" id="captcha-input" class="form-control" placeholder="Entrez le code ci-dessus" autocomplete="off" style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
                    <span id="error-captcha" class="error-text"></span>
                </div>

                <button type="submit" class="cta-button hover-glow" style="width: 100%; border:none; cursor:pointer;">Se connecter</button>
            </form>
            
            <p style="text-align: center; margin-top: 1.5rem;">
                <a href="forgot_password.php" style="color: #ccc; font-size:0.9rem;">Mot de passe oublié ?</a>
                <br><br>
                Pas de compte ? <a href="register.php" style="color: hsl(157 100% 50%);">S'inscrire</a>
            </p>
        </div>
    </div>

    <!-- SCRIPT JAVASCRIPT -->
    <script>
        // Variable globale pour stocker le vrai code
        let generatedCode = "";

        // 1. Fonction pour générer une chaîne aléatoire
        function generateCaptcha() {
            // Liste des caractères autorisés (Lettres + Chiffres + Spéciaux)
            // J'ai évité les guillemets ' et " et les chevrons < > pour éviter les bugs d'affichage
            const chars = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+?=";
            
            let result = "";
            for (let i = 0; i < 6; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            
            // Stocker le code
            generatedCode = result;
            
            // Afficher le code dans la div
            document.getElementById("captcha-preview").innerText = result;
            
            // Vider le champ de saisie
            document.getElementById("captcha-input").value = "";
        }

        document.addEventListener("DOMContentLoaded", function() {
            
            // Générer un code au chargement de la page
            generateCaptcha();

            const form = document.getElementById("authForm");
            
            form.addEventListener("submit", function(e) {
                let isValid = true;
                
                const email = document.getElementById("email");
                const password = document.getElementById("password");
                const captchaInput = document.getElementById("captcha-input");
                
                // Reset errors
                document.querySelectorAll('.error-text').forEach(el => el.innerText = '');
                
                // Email
                if(email.value.trim() === "") {
                    document.getElementById("error-email").innerText = "Email requis.";
                    isValid = false;
                }
                
                // Password
                if(password.value.trim() === "") {
                    document.getElementById("error-password").innerText = "Mot de passe requis.";
                    isValid = false;
                }
                
                // --- VALIDATION DU CAPTCHA JS ---
                if(captchaInput.value.trim() === "") {
                    document.getElementById("error-captcha").innerText = "Veuillez entrer le code.";
                    isValid = false;
                } 
                // On compare en majuscule pour que l'utilisateur puisse taper 'a' au lieu de 'A'
                // Mais pour les caractères spéciaux, ils doivent être exacts
                else if (captchaInput.value.toUpperCase() !== generatedCode) {
                    document.getElementById("error-captcha").innerText = "Code incorrect. Réessayez.";
                    // Si faux, on régénère le code pour éviter le bruteforce
                    generateCaptcha(); 
                    isValid = false;
                }

                if(!isValid) e.preventDefault();
            });
        });
    </script>
</body>
</html>