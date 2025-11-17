<?php
require_once 'db.php';

// 1. Vérification de l'ID dans l'URL (ex: post_detail.php?id=4)
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Ce post n'existe pas.");
}

$post_id = (int)$_GET['id'];

// --- PARTIE A : TRAITEMENT DU FORMULAIRE DE COMMENTAIRE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['comment_content'])) {
        $content = $_POST['comment_content'];
        $user_id = 1; // TOUJOURS NOTRE UTILISATEUR TEST (ID 1)

        $sqlInsert = "INSERT INTO comments (post_id, user_id, content) VALUES (:post_id, :user_id, :content)";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':post_id' => $post_id,
            ':user_id' => $user_id,
            ':content' => $content
        ]);

        // On recharge la page pour voir le commentaire s'afficher
        header("Location: post_detail.php?id=" . $post_id);
        exit;
    }
}

// --- PARTIE B : RÉCUPÉRER LES INFOS DU POST ---
$sqlPost = "SELECT posts.*, users.pseudo 
            FROM posts 
            JOIN users ON posts.user_id = users.id 
            WHERE posts.id = :id";
$stmt = $pdo->prepare($sqlPost);
$stmt->execute([':id' => $post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
    die("Post introuvable.");
}

// --- PARTIE C : RÉCUPÉRER LES COMMENTAIRES ---
$sqlComments = "SELECT comments.*, users.pseudo 
                FROM comments 
                JOIN users ON comments.user_id = users.id 
                WHERE comments.post_id = :post_id 
                ORDER BY comments.created_at DESC"; // Les plus récents en haut
$stmtComments = $pdo->prepare($sqlComments);
$stmtComments->execute([':post_id' => $post_id]);
$comments = $stmtComments->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($post['title']); ?> - InnovaTech</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header class="glass-card">
        <nav class="container">
            <a href="forum.php" class="logo glow-text">InnovaTech</a>
            <a href="forum.php" class="cta-button">Retour au forum</a>
        </nav>
    </header>

    <main class="container">
        
        <article class="card glass-card" style="margin-top: 40px; padding: 30px;">
            <h1 style="color: hsl(var(--primary));"><?php echo htmlspecialchars($post['title']); ?></h1>
            
            <div class="post-meta" style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid hsl(var(--border));">
                Posté par <span class="author-highlight"><?php echo htmlspecialchars($post['pseudo']); ?></span>
                le <?php echo date('d/m/Y à H:i', strtotime($post['created_at'])); ?>
            </div>

            <div class="post-content" style="font-size: 1.1rem; line-height: 1.6;">
                <?php echo nl2br(htmlspecialchars($post['content'])); ?>
            </div>
        </article>

        <div class="comment-form-section" style="margin-top: 40px;">
            <h3 class="glow-text">Répondre à ce sujet</h3>
            
            <form action="" method="POST" class="glass-card" style="padding: 20px;">
                <textarea name="comment_content" rows="3" required placeholder="Votre réponse..."></textarea>
                <button type="submit" class="cta-button hover-glow" style="margin-top: 10px; border: none;">Envoyer la réponse</button>
            </form>
        </div>

        <div class="comments-list" style="margin-top: 50px; margin-bottom: 50px;">
            <h3 style="margin-bottom: 20px;"><?php echo count($comments); ?> Commentaire(s)</h3>

            <?php if (count($comments) == 0): ?>
                <p style="color: hsl(var(--muted-foreground));">Aucun commentaire pour l'instant. Soyez le premier !</p>
            <?php else: ?>
                
                <?php foreach ($comments as $comment): ?>
                    <div class="glass-card" style="padding: 15px; margin-bottom: 15px; border-left: 3px solid hsl(var(--primary));">
                        <div style="font-size: 0.9rem; margin-bottom: 5px; color: hsl(var(--muted-foreground));">
                            <strong><?php echo htmlspecialchars($comment['pseudo']); ?></strong> 
                            • <?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?>
                        </div>
                        <div>
                            <?php echo nl2br(htmlspecialchars($comment['content'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            <?php endif; ?>
        </div>

    </main>
</body>
</html>