<?php
require_once 'db.php';


if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Erreur : Aucun post spécifié.");
}
$post_id = (int)$_GET['id'];
$user_id = 1; 


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['reason'])) {
        $reason = $_POST['reason'];

        
        $stmt = $pdo->prepare("INSERT INTO reports (post_id, user_id, reason) VALUES (:post_id, :user_id, :reason)");
        $stmt->execute([
            ':post_id' => $post_id,
            ':user_id' => $user_id,
            ':reason' => $reason
        ]);

        
        echo "<script>alert('Le contenu a été signalé aux administrateurs.'); window.location.href='post_detail.php?id=$post_id';</script>";
        exit;
    } else {
        $error = "Merci d'indiquer une raison.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Signaler un contenu</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="glass-card">
        <nav class="container">
            <a href="forum.php" class="logo glow-text">InnovaTech</a>
        </nav>
    </header>

    <main class="container" style="display:flex; justify-content:center; margin-top:50px;">
        <div class="card glass-card" style="width: 100%; max-width: 500px; padding: 30px;">
            
            <h2 style="color: hsl(var(--destructive)); margin-top:0;">⚠️ Signaler ce contenu</h2>
            <p>Aidez-nous à garder la communauté saine.</p>

            <form action="" method="POST">
                <label for="reason">Pourquoi signalez-vous ce post ?</label>
                <select name="reason" id="reason" style="width:100%; padding:10px; margin-bottom:20px; background:hsl(var(--input)); color:white; border:1px solid hsl(var(--border)); border-radius:8px;">
                    <option value="Spam ou Publicité">Spam ou Publicité</option>
                    <option value="Contenu haineux ou insultes">Contenu haineux ou insultes</option>
                    <option value="Information fausse">Information fausse</option>
                    <option value="Autre">Autre</option>
                </select>

                <div style="display:flex; gap:10px;">
                    <button type="submit" class="cta-button" style="background: hsl(var(--destructive)); border:none; cursor:pointer;">
                        Envoyer le signalement
                    </button>
                    <a href="post_detail.php?id=<?php echo $post_id; ?>" style="padding:10px; color:white; text-decoration:none;">Annuler</a>
                </div>
            </form>

        </div>
    </main>
</body>
</html>
