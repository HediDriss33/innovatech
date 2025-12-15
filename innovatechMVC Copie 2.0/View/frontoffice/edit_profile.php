<?php
session_start();
include '../../Controller/UtilisateurC.php';

if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

$userC = new UtilisateurC();
$joueur = $userC->recupererJoueur($_SESSION['id']);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email']; // <-- Récupération de l'email
    $pseudo = $_POST['pseudo'];
    $bio = $_POST['bio'];
    $avatarName = null;

    // Gestion Upload Avatar
    if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
        $fileExt = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        $avatarName = uniqid() . '.' . $fileExt;
        move_uploaded_file($_FILES['avatar']['tmp_name'], 'uploads/' . $avatarName);
    }

    // Appel de la fonction mise à jour (avec l'email en 4ème paramètre)
    $userC->miseAJourProfil($_SESSION['id'], $nom, $prenom, $email, $pseudo, $bio, $avatarName);
    
    header('Location: profile.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Profil - InnovaTech</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .form-group { margin-bottom: 1.5rem; }
        .form-control {
            width: 100%;
            padding: 0.8rem;
            background: hsl(var(--input) / 0.5);
            border: 1px solid hsl(var(--border));
            color: white;
            border-radius: var(--radius);
        }
        textarea.form-control { resize: vertical; min-height: 100px; }
    </style>
</head>
<body>

    <?php include 'partials/header.php'; ?>

    <main class="container" style="padding-top: 150px; padding-bottom: 50px;">
        <div class="glass-card glow-border" style="padding: 3rem; max-width: 600px; margin: 0 auto;">
            <h2 class="glow-text" style="text-align: center; margin-bottom: 2rem;">Modifier mes informations</h2>

            <form id="editForm" action="" method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="avatar">Photo de profil (Avatar)</label>
                    <input type="file" name="avatar" id="avatar" class="form-control" accept="image/*">
                </div>

                <div class="form-group">
                    <label for="pseudo">Pseudo</label>
                    <input type="text" name="pseudo" id="pseudo" class="form-control" value="<?php echo htmlspecialchars($joueur['pseudo']); ?>">
                    <span id="error-pseudo" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="nom">Nom</label>
                    <input type="text" name="nom" id="nom" class="form-control" value="<?php echo htmlspecialchars($joueur['nom']); ?>">
                    <span id="error-nom" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="prenom">Prénom</label>
                    <input type="text" name="prenom" id="prenom" class="form-control" value="<?php echo htmlspecialchars($joueur['prenom']); ?>">
                    <span id="error-prenom" class="error-text"></span>
                </div>

                <!-- NOUVEAU CHAMP EMAIL -->
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="text" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($joueur['email']); ?>">
                    <span id="error-email" class="error-text"></span>
                </div>

                <div class="form-group">
                    <label for="bio">Bio</label>
                    <!-- Correction PHP 5.6 pour la bio -->
                    <textarea name="bio" id="bio" class="form-control"><?php echo htmlspecialchars(!empty($joueur['bio']) ? $joueur['bio'] : ''); ?></textarea>
                </div>

                <div style="display: flex; gap: 10px;">
                    <button type="submit" class="cta-button hover-glow" style="flex: 1; border:none; cursor:pointer;">Enregistrer</button>
                    <a href="profile.php" class="cta-button-outline" style="text-align: center;">Annuler</a>
                </div>

            </form>
        </div>
    </main>

    <script src="js/validation.js"></script>
</body>
</html>