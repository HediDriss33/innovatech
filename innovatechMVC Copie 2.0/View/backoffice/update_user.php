<?php
session_start();
include '../../Controller/UtilisateurC.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../frontoffice/login.php');
    exit();
}

$userC = new UtilisateurC();
$joueur = null;

if (isset($_GET['id'])) {
    $joueur = $userC->recupererJoueur($_GET['id']);
}

if (isset($_POST['modifier'])) {
    // On envoie aussi le champ password
    $userC->modifierJoueur($_POST['id'], $_POST['email'], $_POST['pseudo'], $_POST['password']);
    header('Location: admin.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Joueur</title>
    <link rel="stylesheet" href="../frontoffice/style.css">
    <link rel="stylesheet" href="admin-style.css">
</head>
<body class="admin-body" style="display:flex; align-items:center; justify-content:center; height:100vh;">

    <div class="glass-card glow-border" style="padding: 3rem; width: 100%; max-width: 500px;">
        <h2 class="glow-text" style="text-align: center; margin-bottom: 2rem;">Modifier le Joueur</h2>
        <form action="" method="POST">
            <input type="hidden" name="id" value="<?php echo $joueur['id_utilisateur']; ?>">
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; color:hsl(var(--primary)); margin-bottom:0.5rem;">Pseudo</label>
                <input type="text" name="pseudo" value="<?php echo $joueur['pseudo']; ?>" class="form-control" style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
            </div>
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; color:hsl(var(--primary)); margin-bottom:0.5rem;">Email</label>
                <input type="email" name="email" value="<?php echo $joueur['email']; ?>" class="form-control" style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
            </div>
            <!-- NOUVEAU CHAMP MOT DE PASSE -->
            <div style="margin-bottom: 1.5rem;">
                <label style="display:block; color:hsl(var(--primary)); margin-bottom:0.5rem;">Nouveau Mot de passe</label>
                <!-- Ajout de autocomplete="new-password" pour dire au navigateur de ne pas pré-remplir ni analyser ce champ comme une connexion -->
                <input type="password" name="password" placeholder="Laisser vide si inchangé" class="form-control"autocomplete="new-password"style="width:100%; padding:10px; background:rgba(255,255,255,0.1); border:1px solid #444; color:white; border-radius:5px;">
            </div>
            <button type="submit" name="modifier" class="cta-button hover-glow" style="width:100%; border:none; cursor:pointer; margin-bottom:10px;">
                Enregistrer
            </button>
            <a href="admin.php" style="display:block; text-align:center; color:white; text-decoration:none;">Annuler</a>
        </form>
    </div>

</body>
</html>