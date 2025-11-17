<?php
require_once 'db.php';

// Traitement (Identique à avant)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['title']) && !empty($_POST['content'])) {
        $title = $_POST['title'];
        $content = $_POST['content'];
        $user_id = 1; 

        try {
            $sql = "INSERT INTO posts (user_id, title, content) VALUES (:user_id, :title, :content)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':user_id' => $user_id, ':title' => $title, ':content' => $content]);
            header('Location: forum.php');
            exit;
        } catch (PDOException $e) {
            $error_message = "Erreur : " . $e->getMessage();
        }
    } else {
        $error_message = "Veuillez remplir tous les champs.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Sujet - InnovaTech</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="glass-card">
        <nav class="container">
            <a href="forum.php" class="logo glow-text">InnovaTech</a>
        </nav>
    </header>

    <main>
        <div class="form-card glass-card hover-glow">
            
            <h1 style="text-align: center; margin-bottom: 10px;">Posez votre question</h1>
            <p style="text-align: center; color: hsl(var(--muted-foreground)); margin-bottom: 20px;">
                La communauté est là pour vous aider.
            </p>

            <?php if (isset($error_message)): ?>
                <p style="color: hsl(var(--destructive)); text-align: center;"><?php echo $error_message; ?></p>
            <?php endif; ?>

            <form action="" method="POST">
                
                <div>
                    <label for="title">Titre du sujet</label>
                    <input type="text" id="title" name="title" required placeholder="Ex: Comment centrer une div ?">
                </div>

                <div style="margin-top: 20px;">
                    <label for="content">Votre message</label>
                    <textarea id="content" name="content" rows="6" required placeholder="Expliquez votre problème en détail..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="cta-button hover-glow" style="border:none; flex: 1;">
                        Publier
                    </button>
                    
                    <a href="forum.php" class="cta-button" style="background: transparent; border: 1px solid hsl(var(--border)); text-align: center;">
                        Annuler
                    </a>
                </div>

            </form>
        </div>
    </main>

</body>
</html>