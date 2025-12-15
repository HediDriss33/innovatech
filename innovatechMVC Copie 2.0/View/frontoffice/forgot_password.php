<?php
session_start();
include '../../Controller/UtilisateurC.php';

// Initialisation de la variable message pour éviter l'erreur "Undefined variable"
$message = "";

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $userC = new UtilisateurC();
    $token = $userC->recupererToken($email);

    if ($token) {
        $to = $email;
        $subject = "Réinitialisation de mot de passe - InnovaTech";
        
        // ATTENTION : Si ton dossier a des espaces, il faut les écrire %20
        // Exemple : innovatechMVC%20Copie%202.0
        $link = "http://localhost/innovatechMVC%20Copie%202.0/View/frontoffice/reset_password.php?token=" . $token;
        
        $body = "Bonjour,\n\nCliquez sur ce lien pour réinitialiser votre mot de passe :\n" . $link . "\n\nCe lien expire dans 1 heure.";
        $headers = "From: no-reply@innovatech.com";

        if (mail($to, $subject, $body, $headers)) {
            $message = "<span style='color:#00ff9d'>Email envoyé ! Vérifiez votre boîte de réception.</span>";
        } else {
            $message = "<span style='color:red'>Erreur d'envoi. Vérifiez la config XAMPP.</span>";
        }
    } else {
        $message = "<span style='color:red'>Aucun compte associé à cet email.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
    <link rel="stylesheet" href="style.css">
    <!-- Style CSS interne pour les erreurs en rouge -->
    <style>
        .error-text {
            color: #ff4444;
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
            font-weight: bold;
        }
        .input-error {
            border-color: #ff4444 !important;
        }
    </style>
</head>
<body>
    <div class="auth-container" style="display:flex; justify-content:center; align-items:center; height:100vh;">
        <div class="glass-card glow-border" style="padding: 3rem; width: 100%; max-width: 400px;">
            <h2 class="glow-text" style="text-align: center;">Récupération</h2>
            <p style="color:#ccc; text-align:center; font-size:0.9rem;">Entrez votre email pour recevoir un lien.</p>
            
            <div style="text-align:center; margin-bottom:1rem;"><?php echo $message; ?></div>

            <!-- Formulaire avec ID "forgotForm" -->
            <form id="forgotForm" action="" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="color:hsl(157 100% 50%); display:block; margin-bottom:5px;">Email</label>
                    
                    <!-- Input avec ID "email" -->
                    <input type="text" id="email" name="email" class="form-control" 
                           style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
                    
                    <!-- Zone d'erreur -->
                    <span id="error-email" class="error-text"></span>
                </div>
                
                <button type="submit" class="cta-button hover-glow" style="width: 100%; border:none; cursor:pointer;">Envoyer</button>
            </form>
            <div style="text-align:center; margin-top:1rem;">
                <a href="login.php" style="color:white;">Retour</a>
            </div>
        </div>
    </div>

    <!-- SCRIPT JAVASCRIPT DIRECTEMENT DANS LE FICHIER -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("forgotForm");
            
            form.addEventListener("submit", function(e) {
                let isValid = true;
                const emailInput = document.getElementById("email");
                const errorSpan = document.getElementById("error-email");
                const emailPattern = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

                // Reset du style
                emailInput.style.borderColor = "#444"; // Couleur de base
                errorSpan.innerText = "";

                // Validation
                if (emailInput.value.trim() === "") {
                    emailInput.style.borderColor = "#ff4444";
                    errorSpan.innerText = "L'email est requis.";
                    isValid = false;
                } else if (!emailPattern.test(emailInput.value)) {
                    emailInput.style.borderColor = "#ff4444";
                    errorSpan.innerText = "Format d'email invalide.";
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault(); // Bloque l'envoi PHP
                }
            });
        });
    </script>
</body>
</html>