<?php
require_once 'db.php';

$sql = "SELECT posts.*, users.pseudo 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC";
$stmt = $pdo->query($sql);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Community Hub - InnovaTech</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>

    <header class="glass-card">
        <nav class="container">
            <a href="forum.php" class="logo glow-text">InnovaTech</a>
            <a href="../backoffice/admin_reports.php" style="color: #666; font-size: 0.8rem; text-decoration: none;">Accès Admin</a>
        </nav>
    </header>

    <main class="container">
        
        <div class="hero" style="padding: 3rem 0; text-align: left;">
            <h1 class="glow-text">Espace Communautaire</h1>
            <p>Partagez, discutez, innovez.</p>
            <a href="create_post.php" class="cta-button hover-glow">
                + Nouveau Sujet
            </a>
        </div>

        <div class="forum-grid">
            <?php foreach ($posts as $post): ?>
                
                <article class="card glass-card hover-glow" style="margin-bottom: 20px;">
                    <h2 style="color: hsl(var(--primary)); margin-top:0;"><?php echo htmlspecialchars($post['title']); ?></h2>
                    
                    <div class="post-meta" style="color: hsl(var(--muted-foreground)); margin-bottom: 15px; font-size: 0.9rem;">
                        <span>Par <strong style="color: white;">@<?php echo htmlspecialchars($post['pseudo']); ?></strong></span>
                        <span>• <?php echo date('d/m/Y', strtotime($post['created_at'])); ?></span>
                    </div>
                    
                    <p style="margin-bottom: 1.5rem; color: #ccc; line-height: 1.5;">
                        <?php 
                        $content = htmlspecialchars($post['content']);
                        echo (strlen($content) > 150) ? substr($content, 0, 150) . '...' : $content; 
                        ?>
                    </p>
                    
                    <a href="post_detail.php?id=<?php echo $post['id']; ?>" class="neon-line" style="color: hsl(var(--primary)); font-weight: bold; text-decoration: none;">
                        Lire la discussion &rarr;
                    </a>
                </article>

            <?php endforeach; ?>
        </div>

    </main>
</body>
</html>
