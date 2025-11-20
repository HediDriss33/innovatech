<?php
require_once 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Ce post n'existe pas.");
}
$post_id = (int)$_GET['id'];


// 3 pour tester en mode ADMIN (boutons rouges + signaler décalé)
// 1 pour tester en mode MEMBRE (juste le bouton signaler à droite)
$current_user_id = 1; 

$stmtUser = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmtUser->execute([$current_user_id]);
$currentUser = $stmtUser->fetch();
$isAdmin = ($currentUser && $currentUser['role'] === 'admin');



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['comment_content'])) {
        $content = $_POST['comment_content'];
        
        $sqlInsert = "INSERT INTO comments (post_id, user_id, content) VALUES (:post_id, :user_id, :content)";
        $stmtInsert = $pdo->prepare($sqlInsert);
        $stmtInsert->execute([
            ':post_id' => $post_id,
            ':user_id' => $current_user_id,
            ':content' => $content
        ]);

        header("Location: post_detail.php?id=" . $post_id);
        exit;
    }
}



$sqlPost = "SELECT posts.*, users.pseudo 
            FROM posts 
            JOIN users ON posts.user_id = users.id 
            WHERE posts.id = :id";
$stmt = $pdo->prepare($sqlPost);
$stmt->execute([':id' => $post_id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) die("Post introuvable.");


$sqlComments = "SELECT comments.*, users.pseudo 
                FROM comments 
                JOIN users ON comments.user_id = users.id 
                WHERE comments.post_id = :post_id 
                ORDER BY comments.created_at DESC";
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
        
        <article class="card glass-card" style="margin-top: 40px; padding: 30px; position: relative;">
            
            <?php if ($isAdmin): ?>
                <a href="delete.php?type=post&id=<?php echo $post['id']; ?>" 
                   class="btn-delete" 
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce sujet entier ?');">
                   🗑️ Supprimer
                </a>
            <?php endif; ?>

            <a href="report_post.php?id=<?php echo $post['id']; ?>" 
               style="position: absolute; top: 20px; right: <?php echo $isAdmin ? '160px' : '20px'; ?>; 
                      color: #ff9f43; border: 1px solid #ff9f43; padding: 8px 15px; 
                      border-radius: var(--radius); text-decoration: none; font-weight: bold; font-size: 0.9rem;">
               🚩 Signaler
            </a>


            <h1 style="color: hsl(var(--primary)); margin-right: 280px; margin-top: 0;">
                <?php echo htmlspecialchars($post['title']); ?>
            </h1>
            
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
                <p style="color: hsl(var(--muted-foreground));">Aucun commentaire pour l'instant.</p>
            <?php else: ?>
                
                <?php foreach ($comments as $comment): ?>
                    <div class="glass-card" style="padding: 15px; margin-bottom: 15px; border-left: 3px solid hsl(var(--primary)); position: relative;">
                        
                        <?php if ($isAdmin): ?>
                            <a href="delete.php?type=comment&id=<?php echo $comment['id']; ?>" 
                               class="btn-delete-sm"
                               onclick="return confirm('Supprimer ce commentaire ?');">
                               ✕
                            </a>
                        <?php endif; ?>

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
