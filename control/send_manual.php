<?php
require_once "../   control/send_certif.php";

$success = "";

if (isset($_POST['send'])) {

    $email = $_POST['email'];
    $nom = !empty($_POST['nom']) ? $_POST['nom'] : "Utilisateur Innovatech";

    $score = 100;
    $odd = "-";

    $pdfFile = genererCertificat($nom, $score, $odd);
    envoyerCertificatEmail($email, $nom, $pdfFile);

    $success = "✔ Certificat envoyé avec succès à : $email";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Envoi manuel de certificat</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: radial-gradient(circle at top, #071a2b, #02040a);
            color: white;
        }

        .header {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(0,0,0,0.7);
            padding: 20px 0;
            backdrop-filter: blur(10px);
            z-index: 1000;
            border-bottom: 1px solid rgba(0,255,255,0.2);
        }

        .nav-container {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 40px;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            background: linear-gradient(90deg, cyan, #00ff99);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .neon-line {
            margin-left: 20px;
            text-decoration: none;
            color: white;
            font-weight: bold;
            position: relative;
        }

        .neon-line::after {
            content: "";
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0;
            height: 2px;
            background: cyan;
            transition: 0.3s;
        }

        .neon-line:hover::after {
            width: 100%;
        }

        .certif-card {
            max-width: 420px;
            margin: 180px auto;
            background: rgba(20, 20, 20, 0.85);
            padding: 2.5rem;
            border-radius: 18px;
            box-shadow: 0 0 25px rgba(0, 255, 255, 0.25);
            text-align: center;
            backdrop-filter: blur(10px);
        }

        .certif-card h2 {
            margin-bottom: 2rem;
            font-size: 1.6rem;
            background: linear-gradient(90deg, #00ffff, #00ff99);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .certif-card label {
            display: block;
            text-align: left;
            margin: 12px 0 6px;
            font-size: 0.9rem;
            color: #ccc;
        }

        .certif-card input {
            width: 100%;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: rgba(255,255,255,0.08);
            color: white;
            font-size: 0.95rem;
            outline: none;
        }

        .certif-card input:focus {
            box-shadow: 0 0 10px #00ffff;
        }

        .send-btn {
            margin-top: 25px;
            width: 100%;
            padding: 13px;
            border-radius: 12px;
            border: none;
            background: linear-gradient(90deg, #00ffff, #00ff99);
            color: black;
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .send-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 0 20px #00ffff;
        }

        .success-msg {
            background: rgba(0, 255, 150, 0.15);
            border: 1px solid #00ff99;
            color: #00ff99;
            padding: 12px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 0.9rem;
        }

        .error-msg {
            margin-top: 15px;
            padding: 10px;
            border-radius: 8px;
            background: rgba(255, 0, 0, 0.15);
            border: 1px solid #ff4444;
            color: #ff4444;
            font-size: 0.9rem;
            display: none;
        }

        @keyframes shake {
            0% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            50% { transform: translateX(5px); }
            75% { transform: translateX(-5px); }
            100% { transform: translateX(0); }
        }
    </style>

</head>
<body>

<header class="header">
    <div class="nav-container">
        <a class="logo">INNOVATECH</a>
        <nav>
            <a href="../index.html" class="neon-line">Accueil</a>
            <a href="send_manual.php" class="neon-line">Certificat</a>
        </nav>
    </div>
</header>

<div class="certif-card">

    <h2>📤 Envoyer un certificat manuellement</h2>

    <?php if (!empty($success)) : ?>
        <div class="success-msg"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" id="certifForm">

        <label>Email du destinataire</label>
        <input type="email" name="email" id="email" placeholder="exemple@gmail.com">

        <label>Nom du destinataire (facultatif)</label>
        <input type="text" name="nom" placeholder="Nom complet">

        <button type="submit" name="send" class="send-btn">
            Envoyer le certificat
        </button>

    </form>

    <div id="error-msg" class="error-msg"></div>

</div>


<script>
document.getElementById("certifForm").addEventListener("submit", function(e) {

    const email = document.getElementById("email").value.trim();
    const errorBox = document.getElementById("error-msg");

    errorBox.style.display = "none";
    errorBox.innerHTML = "";
    
 
    if (email === "") {
        e.preventDefault();
        errorBox.style.display = "block";
        errorBox.innerHTML = "❌ Veuillez saisir une adresse e-mail.";
        errorBox.style.animation = "shake 0.4s";
        return;
    }

    
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        e.preventDefault();
        errorBox.style.display = "block";
        errorBox.innerHTML = "❌ Adresse e-mail invalide.";
        errorBox.style.animation = "shake 0.4s";
        return;
    }
});
</script>

</body>
</html>
