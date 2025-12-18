<?php
session_start();
include '../../Controller/UtilisateurC.php';

$message = "";

// 1. LOGIQUE DE CONNEXION PHP
if (isset($_POST['email']) && isset($_POST['password'])) {
    
    // Note : Le Captcha est validé par JS avant d'arriver ici.
    
    $userC = new UtilisateurC();
    $user = $userC->connexionUser($_POST['email'], $_POST['password']);

    if ($user) {
        if ($user['is_banned'] == 1) {
            $message = "Votre compte a été suspendu par un administrateur !";
        } 
        else {
            // Connexion autorisée (Code existant)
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
        }
    } else {
        $message = "Email ou mot de passe incorrect";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - InnovaTech</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* --- Styles de base --- */
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            padding-top: 100px;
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
        .error-text { color: #ff4444; font-size: 0.85rem; margin-top: 5px; display: block; font-weight: bold; }

        /* --- Style du Captcha (Intégré) --- */
        .captcha-container {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }
        .captcha-preview {
            background-image: url('https://www.transparenttextures.com/patterns/dark-matter.png');
            background-color: #222;
            color: #00ff9d;
            font-family: 'Courier New', monospace;
            font-size: 1.5rem;
            font-weight: bold;
            letter-spacing: 5px;
            padding: 10px 20px;
            border-radius: 5px;
            border: 1px solid #444;
            user-select: none;
            text-decoration: line-through;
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
        
        /* --- Styles Caméra Face ID --- */
        #camera-container {
            display: none;
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 9999;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }
        #video {
            border: 3px solid #00ff9d;
            border-radius: 15px;
            box-shadow: 0 0 30px #00ff9d;
            width: 100%; max-width: 640px;
            transform: scaleX(-1);
        }
        #status-text {
            color: white; font-size: 1.5rem; margin-top: 20px; font-weight: bold; text-align: center;
        }
        .close-cam {
            position: absolute; top: 30px; right: 40px; color: white; font-size: 3rem; cursor: pointer;
        }
        .global-alert {
            background: rgba(255, 68, 68, 0.1); /* Fond rouge très transparent */
            border: 1px solid #ff4444;          /* Bordure rouge vif */
            color: #ff4444;                     /* Texte rouge */
            padding: 1rem;
            border-radius: var(--radius);
            margin-bottom: 2rem;
            text-align: center;
            font-weight: 600;
            box-shadow: 0 0 20px rgba(255, 68, 68, 0.2); /* Lueur rouge */
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px; /* Espace entre l'icone et le texte */
            animation: slideDown 0.5s ease-out;
        }

        /* Petite animation d'apparition */
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

    <?php include 'partials/header.php'; ?>

    <div class="auth-container">
        <div class="glass-card glow-border" style="padding: 3rem; width: 100%; max-width: 450px;">
            <h2 class="glow-text" style="text-align: center; margin-bottom: 2rem;">Connexion</h2>
            
            <?php if($message): ?>
                <div class="global-alert">
                    <i class="fas fa-exclamation-triangle"></i> <!-- Icône d'alerte -->
                    <span><?php echo $message; ?></span>
                </div>
            <?php endif; ?>

            <form id="authForm" action="" method="POST">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" id="email" name="email" class="form-control" placeholder="exemple@email.com">
                    <span id="error-email" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input type="password" id="password" name="password" class="form-control">
                    <span id="error-password" class="error-text"></span>
                </div>

                <!-- --- ZONE CAPTCHA --- -->
                <div class="form-group">
                    <label>Vérification de sécurité</label>
                    <div class="captcha-container">
                        <div id="captcha-preview" class="captcha-preview">...</div>
                        <button type="button" class="refresh-btn" onclick="generateCaptcha()" title="Nouveau code">
                            <i class="fas fa-sync-alt"></i>
                        </button>
                    </div>
                    <input type="text" id="captcha-input" class="form-control" placeholder="Entrez le code ci-dessus" autocomplete="off">
                    <span id="error-captcha" class="error-text"></span>
                </div>
                <!-- ------------------- -->

                <button type="submit" class="cta-button hover-glow" style="width: 100%; border:none; cursor:pointer;">
                    Se connecter
                </button>
                
                <div style="text-align: center; margin: 15px 0; color: #666;">- OU -</div>

                <button type="button" id="btn-face-id" class="cta-button-outline hover-glow" style="width: 100%; border-color: #00ff9d; color: #00ff9d; cursor:pointer;">
                    <i class="fas fa-camera"></i> Connexion Face ID
                </button>
            </form>
            
            <p style="text-align: center; margin-top: 1.5rem;">
                Pas de compte ? <a href="register.php" style="color: hsl(var(--primary));">S'inscrire</a>
            </p>
        </div>
    </div>

    <!-- Overlay Caméra -->
    <div id="camera-container">
        <span class="close-cam" onclick="closeCamera()">&times;</span>
        <video id="video" width="640" height="480" autoplay muted></video>
        <p id="status-text"><i class="fas fa-spinner fa-spin"></i> Initialisation...</p>
    </div>

    <!-- Scripts -->
    <script src="js/face-api.min.js"></script>

    <script>
        // --- 1. LOGIQUE CAPTCHA ---
        let generatedCode = "";

        function generateCaptcha() {
            const chars = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()_+?=";
            let result = "";
            for (let i = 0; i < 6; i++) {
                result += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            generatedCode = result;
            document.getElementById("captcha-preview").innerText = result;
            document.getElementById("captcha-input").value = "";
        }

        // --- 2. LOGIQUE FACE ID & VALIDATION ---
        const video = document.getElementById('video');
        const container = document.getElementById('camera-container');
        const statusText = document.getElementById('status-text');
        const btnFaceId = document.getElementById('btn-face-id');
        let profileDescriptor = null;
        let streamReference = null;
        let recognitionInterval = null;

        document.addEventListener("DOMContentLoaded", function() {
            
            // Lancer le captcha au démarrage
            generateCaptcha();

            // Gestion de la soumission du formulaire (Email + Mdp + Captcha)
            const form = document.getElementById("authForm");
            form.addEventListener("submit", function(e) {
                let isValid = true;
                const email = document.getElementById("email");
                const password = document.getElementById("password");
                const captchaInput = document.getElementById("captcha-input");

                document.getElementById("error-email").innerText = "";
                document.getElementById("error-password").innerText = "";
                document.getElementById("error-captcha").innerText = "";

                if(email.value.trim() === "") {
                    document.getElementById("error-email").innerText = "Email requis.";
                    isValid = false;
                }
                if(password.value.trim() === "") {
                    document.getElementById("error-password").innerText = "Mot de passe requis.";
                    isValid = false;
                }
                
                // Vérification Captcha
                if(captchaInput.value.trim() === "") {
                    document.getElementById("error-captcha").innerText = "Veuillez entrer le code de sécurité.";
                    isValid = false;
                } else if (captchaInput.value.toUpperCase() !== generatedCode) {
                    document.getElementById("error-captcha").innerText = "Code incorrect. Réessayez.";
                    generateCaptcha(); // Nouveau code si erreur
                    isValid = false;
                }

                if(!isValid) e.preventDefault();
            });

            // Chargement IA
            Promise.all([
                faceapi.nets.ssdMobilenetv1.loadFromUri('js/models'),
                faceapi.nets.faceLandmark68Net.loadFromUri('js/models'),
                faceapi.nets.faceRecognitionNet.loadFromUri('js/models')
            ]).then(() => console.log("IA Chargée"));
        });

        // --- 3. FACE ID CLICK ---
        btnFaceId.addEventListener('click', async () => {
            const email = document.getElementById('email').value;
            const errEmail = document.getElementById('error-email');

            if (!email) {
                errEmail.innerText = "Entrez votre email pour Face ID.";
                return;
            } else {
                errEmail.innerText = "";
            }

            btnFaceId.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analyse...';
            btnFaceId.disabled = true;

            const formData = new FormData();
            formData.append('action', 'ajax_get_photo');
            formData.append('email', email);

            try {
                const response = await fetch('../../Controller/auth_faceid.php', { method: 'POST', body: formData });
                const data = await response.json();

                if (data.success) {
                    try {
                        const img = await faceapi.fetchImage('uploads/' + data.photo);
                        const detection = await faceapi.detectSingleFace(img).withFaceLandmarks().withFaceDescriptor();

                        if (detection) {
                            profileDescriptor = detection.descriptor;
                            container.style.display = 'flex';
                            statusText.innerText = "Regardez la caméra...";
                            statusText.style.color = "white";
                            video.style.borderColor = "#00ff9d";
                            startVideo();
                        } else {
                            alert("Visage non détecté sur l'avatar.");
                        }
                    } catch (err) { alert("Erreur chargement avatar."); }
                } else {
                    alert(data.message);
                }
            } catch (e) {
                console.error(e);
                alert("Erreur technique.");
            } finally {
                btnFaceId.innerHTML = '<i class="fas fa-camera"></i> Connexion Face ID';
                btnFaceId.disabled = false;
            }
        });

        function startVideo() {
            navigator.mediaDevices.getUserMedia({ video: {} })
                .then(stream => {
                    video.srcObject = stream;
                    streamReference = stream;
                })
                .catch(err => {
                    alert("Erreur Caméra: " + err);
                    closeCamera();
                });
        }

        video.addEventListener('play', () => {
            let attempts = 0;
            const maxAttempts = 20;

            recognitionInterval = setInterval(async () => {
                if (container.style.display === 'none') { clearInterval(recognitionInterval); return; }
                const detection = await faceapi.detectSingleFace(video).withFaceLandmarks().withFaceDescriptor();

                if (detection) {
                    const distance = faceapi.euclideanDistance(profileDescriptor, detection.descriptor);
                    
                    if (distance < 0.5) { 
                        clearInterval(recognitionInterval);
                        statusText.innerText = "✅ RECONNU !";
                        statusText.style.color = "#00ff9d";
                        video.style.borderColor = "#00ff9d";
                        
                        const formData = new FormData();
                        formData.append('action', 'login_with_face');
                        formData.append('email', document.getElementById('email').value);

                        fetch('../../Controller/auth_faceid.php', { method: 'POST', body: formData })
                        .then(res => res.json())
                        .then(data => {
                            if (data.success) window.location.href = data.redirect || "index.php";
                            else { alert(data.message); closeCamera(); }
                        });
                    } else {
                        attempts++;
                        statusText.innerText = "Visage inconnu ("+attempts+"/"+maxAttempts+")";
                        statusText.style.color = "#ff4444";
                        video.style.borderColor = "#ff4444";

                        if(attempts >= maxAttempts) {
                            clearInterval(recognitionInterval);
                            statusText.innerText = "⛔ ÉCHEC. Utilisez le mot de passe.";
                            setTimeout(() => {
                                closeCamera();
                            }, 1500);
                        }
                    }
                }
            }, 500);
        });

        function closeCamera() {
            container.style.display = 'none';
            if (recognitionInterval) clearInterval(recognitionInterval);
            if(streamReference) streamReference.getTracks().forEach(t => t.stop());
            video.srcObject = null;
        }
    </script>
</body>
</html>