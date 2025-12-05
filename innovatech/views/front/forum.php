<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Forum - InnovaTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header class="glass-card glow-border">
        <nav class="container">
            <a href="index.php?action=home" class="logo glow-text">InnovaTech</a>
            <ul>
                <li><a href="index.php?action=home" class="neon-line">Accueil</a></li>
                <li><a href="index.php?action=forum" class="neon-line">Forum</a></li>
                <li><a href="index.php?action=admin" class="neon-line" style="color:#ef4444;">Admin</a></li>
            </ul>
        </nav>
    </header>

    <main class="container">
        <section class="hero" style="padding: 3rem 0;">
            <h1 class="glow-text">Espace Communautaire</h1>
            <p>Discutez, partagez, jouez.</p>
            <a href="index.php?action=createPost" class="cta-button hover-glow">+ Nouveau Sujet</a>
        </section>

        <div class="forum-grid">
            <?php foreach ($posts as $post): ?>
                <article class="card glass-card hover-glow" style="margin-bottom: 20px;">
                    <h2 style="color: hsl(var(--primary)); margin-top:0;"><?php echo htmlspecialchars($post['title']); ?></h2>
                    
                    <div class="post-meta">
                        <span>Par <strong style="color: white;"><?php echo htmlspecialchars($post['pseudo']); ?></strong></span>
                        <span>• <?php echo date('d/m/Y', strtotime($post['created_at'])); ?></span>
                    </div>
                    
                    <p style="margin-bottom: 1.5rem; color: #ccc;">
                        <?php 
                        $content = htmlspecialchars($post['content']);
                        echo (strlen($content) > 150) ? substr($content, 0, 150) . '...' : $content; 
                        ?>
                    </p>
                    
                    <a href="index.php?action=detail&id=<?php echo $post['id']; ?>" class="neon-line" style="color: hsl(var(--primary)); font-weight: bold; text-decoration: none;">
                        Lire la discussion &rarr;
                    </a>
                </article>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>