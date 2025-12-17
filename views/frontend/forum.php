<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum - InnovaTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style_forum.css">
</head>
<body>

    <header class="glass-card glow-border">
        <nav class="container">
            <a href="index.php?entity=dashboard" class="logo glow-text">InnovaTech</a>
            <ul>
                <li><a href="index.php?entity=dashboard" class="neon-line">Accueil</a></li>
                <li><a href="index.php?entity=forum&action=index" class="neon-line active">Forum</a></li>
                
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <li><a href="index.php?entity=forum&action=admin" class="neon-line" style="color:#ef4444;">Admin Forum</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </header>

    <main class="container">
        
        <section class="hero" style="padding: 3rem 0; text-align: center;">
            <h1 class="glow-text">Espace Communautaire</h1>
            <p style="margin-bottom: 1.5rem;">Discutez, partagez, innovez ensemble.</p>
            
            <a href="index.php?entity=forum&action=createPost" class="cta-button hover-glow" 
               style="background-color: #00ff88 !important; color: #000 !important; font-weight: bold !important; padding: 12px 24px !important; text-decoration: none !important; border-radius: 8px !important; display: inline-block !important;">
                + Nouveau Sujet
            </a>
        </section>

        <div class="forum-grid">
            <?php if (empty($posts)): ?>
                <div class="glass-card" style="text-align: center; padding: 2rem;">
                    <p style="color: #ccc;">Aucun sujet n'a encore été posté. Soyez le premier !</p>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <article class="card glass-card hover-glow" style="margin-bottom: 20px;">
                        <h2 style="color: #00ff88; margin-top:0;">
                            <?php echo htmlspecialchars($post['title']); ?>
                        </h2>
                        
                        <div class="post-meta" style="margin-bottom: 1rem; font-size: 0.9rem; color: #888;">
                            <span>Par <strong style="color: white;"><?php echo htmlspecialchars($post['pseudo'] ?? 'Anonyme'); ?></strong></span>
                            <span>• <?php echo date('d/m/Y', strtotime($post['created_at'])); ?></span>
                        </div>
                        
                        <p style="margin-bottom: 1.5rem; color: #ccc;">
                            <?php 
                            $content = htmlspecialchars($post['content']);
                            if (mb_strlen($content) > 150) {
                                echo mb_substr($content, 0, 150) . '...';
                            } else {
                                echo $content;
                            }
                            ?>
                        </p>
                        
                        <a href="index.php?entity=forum&action=show&id=<?php echo $post['id']; ?>" class="neon-line" style="color: #00ff88; font-weight: bold; text-decoration: none;">
                            Lire la discussion &rarr;
                        </a>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </main>

    <footer style="text-align: center; padding: 2rem 0; color: #666; font-size: 0.8rem;">
        &copy; <?php echo date('Y'); ?> InnovaTech - Tous droits réservés.
    </footer>

</body>
</html>