<?php
session_start();
include '../../Controller/UtilisateurC.php';

$message = "";
$userC = new UtilisateurC();

// Vérification du Token
if (isset($_GET['token'])) {
    $token = $_GET['token'];
    $user = $userC->verifierToken($token);

    if (!$user) {
        die("<h2 style='color:white; text-align:center; margin-top:50px;'>Ce lien est invalide ou a expiré.</h2>");
    }
} else {
    header('Location: login.php');
    exit();
}

// Traitement du changement de mot de passe
if (isset($_POST['password'])) {
    // La validation JS aura déjà vérifié que password == confirm_password
    // Mais on garde une sécurité PHP au cas où
    if ($_POST['password'] === $_POST['confirm_password']) {
        $userC->resetPassword($token, $_POST['password']);
        $message = "Mot de passe modifié avec succès ! <a href='login.php' style='color:#00ff9d'>Connectez-vous</a>";
        $token = null; // Invalide le formulaire après succès
    } else {
        $message = "<span style='color:red'>Les mots de passe ne correspondent pas.</span>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau mot de passe</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .error-text {
            color: #ff4444;
            font-size: 0.85rem;
            margin-top: 5px;
            display: block;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="auth-container" style="display:flex; justify-content:center; align-items:center; height:100vh;">
        <div class="glass-card glow-border" style="padding: 3rem; width: 100%; max-width: 400px;">
            <h2 class="glow-text" style="text-align: center;">Nouveau mot de passe</h2>
            
            <div style="text-align:center; margin-bottom:1rem; color:white;"><?php echo $message; ?></div>

            <?php if ($token): ?>
            <!-- Formulaire avec ID "resetForm" -->
            <form id="resetForm" action="" method="POST">
                <div style="margin-bottom: 1.5rem;">
                    <label style="color:hsl(157 100% 50%); display:block; margin-bottom:5px;">Nouveau mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control" 
                           style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
                    <span id="error-password" class="error-text"></span>
                </div>

                <div style="margin-bottom: 1.5rem;">
                    <label style="color:hsl(157 100% 50%); display:block; margin-bottom:5px;">Confirmer</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                           style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
                    <span id="error-confirm" class="error-text"></span>
                </div>

                <button type="submit" class="cta-button hover-glow" style="width: 100%; border:none; cursor:pointer;">Changer le mot de passe</button>
            </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- SCRIPT JAVASCRIPT DIRECTEMENT DANS LE FICHIER -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("resetForm");
            
            // On vérifie si le formulaire existe (car il peut être caché si le token est invalide)
            if (form) {
                form.addEventListener("submit", function(e) {
                    let isValid = true;
                    
                    const passInput = document.getElementById("password");
                    const confirmInput = document.getElementById("confirm_password");
                    
                    const errorPass = document.getElementById("error-password");
                    const errorConfirm = document.getElementById("error-confirm");

                    // Reset styles
                    passInput.style.borderColor = "#444";
                    confirmInput.style.borderColor = "#444";
                    errorPass.innerText = "";
                    errorConfirm.innerText = "";

                    // Validation Mot de passe
                    if (passInput.value.trim() === "") {
                        passInput.style.borderColor = "#ff4444";
                        errorPass.innerText = "Le mot de passe est requis.";
                        isValid = false;
                    } else if (passInput.value.length < 6) {
                        passInput.style.borderColor = "#ff4444";
                        errorPass.innerText = "Minimum 6 caractères.";
                        isValid = false;
                    }

                    // Validation Confirmation
                    if (confirmInput.value.trim() === "") {
                        confirmInput.style.borderColor = "#ff4444";
                        errorConfirm.innerText = "Confirmation requise.";
                        isValid = false;
                    } else if (confirmInput.value !== passInput.value) {
                        confirmInput.style.borderColor = "#ff4444";
                        errorConfirm.innerText = "Les mots de passe ne correspondent pas.";
                        isValid = false;
                    }

                    if (!isValid) {
                        e.preventDefault(); // Bloque l'envoi PHP
                    }
                });
            }
        });
    </script>
</body>
</html>