<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($post['title'] ?? 'Détail du Post'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <?php 
    if (!$post) {
        // Rediriger si le post n'existe pas (protection contre l'accès par ID invalide)
        header('Location: index.php?action=forum');
        exit;
    }
    ?>

    <header class="glass-card">
        <nav class="container">
            <a href="index.php?action=forum" class="logo glow-text">InnovaTech</a>
            <a href="index.php?action=forum" class="cta-button">Retour au Forum</a>
        </nav>
    </header>

    <main class="container">
        
        <article class="card glass-card" style="margin-top: 20px; padding: 30px; position: relative;">
            
            <?php 
            require_once 'models/Utility.php';
            $is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
            $is_author = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == ($post['user_id'] ?? null));
            
            // Logique de suppression
            $delete_url = '';
            $confirmation = '';
            $btn_style = '';
            $delete_right_position = '20px'; // Position par défaut (pour le bouton Signaler si aucun bouton Admin/Auteur)
            
            if ($is_admin) {
                $delete_url = "index.php?action=adminDeletePost&id={$post['id']}";
                $confirmation = 'Êtes-vous sûr de vouloir SUPPRIMER ce post et tous ses commentaires ? (ACTION ADMIN)';
                $btn_style = 'background-color: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444;';
                $delete_right_position = '150px'; // Décalé pour laisser la place au Signaler
            } elseif ($is_author) {
                $delete_url = "index.php?action=deleteMyPost&id={$post['id']}";
                $confirmation = 'Êtes-vous sûr de vouloir SUPPRIMER VOTRE post et tous ses commentaires ?';
                $btn_style = 'background-color: rgba(0, 150, 255, 0.1); border: 1px solid #0096ff; color: #0096ff;';
                $delete_right_position = '150px'; // Décalé pour laisser la place au Signaler
            }
            ?>

            <?php if ($is_author): ?>
                 <a href="index.php?action=editPost&id=<?php echo $post['id']; ?>"
                    class="btn-edit" 
                    style="position: absolute; top: 20px; right: 280px; z-index: 10; padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; text-decoration: none; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; background-color: rgba(0, 150, 255, 0.1); border: 1px solid #0096ff; color: #0096ff;">
                    <i class="fas fa-edit"></i> Modifier le Post
                </a>
            <?php endif; ?>

            <?php if ($is_admin || $is_author): ?>
                <a href="<?php echo $delete_url; ?>"
                   class="btn-delete" 
                   onclick="return confirm('<?php echo $confirmation; ?>')"
                   style="position: absolute; top: 20px; right: <?php echo $is_author ? '150px' : $delete_right_position; ?>; z-index: 10; padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; text-decoration: none; cursor: pointer; display: inline-flex; align-items: center; gap: 5px; <?php echo $btn_style; ?>">
                    <i class="fas fa-trash"></i> Supprimer le Post
                </a>
            <?php endif; ?>
            
            <form action="index.php?action=reportPost&id=<?php echo $post['id']; ?>" method="POST" style="position: absolute; top: 20px; right: 20px; display:inline-block;">
                <input type="hidden" name="reason" value="Contenu inapproprié">
                <button type="submit" class="btn-report" style="padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; background:transparent; border:1px solid orange; color:orange; cursor:pointer;">🚩 Signaler</button>
            </form>

            <h1 style="color: hsl(var(--primary)); margin-top: 0; margin-right: 250px;">
                <?php echo htmlspecialchars($post['title'] ?? 'Titre non trouvé'); ?>
            </h1>
            
            <div class="post-meta" style="border-bottom: 1px solid hsl(var(--border)); padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    Posté par <strong style="color:white;"><?php echo htmlspecialchars($post['pseudo'] ?? 'Inconnu'); ?></strong>
                    <br>
                    <span style="font-size: 0.9rem; color: #ccc;">Publié le <?php echo date('d/m/Y à H:i', strtotime($post['created_at'] ?? 'now')); ?></span>
                </div>
                
                <button class="like-button <?php echo $hasLiked ? 'active' : ''; ?>" 
                        data-post-id="<?php echo $post['id']; ?>" 
                        style="background: none; border: none; cursor: pointer; color: #ccc; display: flex; align-items: center;">
                    <i class="<?php echo $hasLiked ? 'fas' : 'far'; ?> fa-heart" style="font-size: 1.8rem;"></i>
                    <span class="like-count" style="margin-left: 10px; font-size: 1.5rem; color: white;"><?php echo $post['likes_count'] ?? 0; ?></span>
                </button>
            </div>

            <div class="post-content" style="font-size: 1.1rem; line-height: 1.6;">
                <?php 
                // Application de la censure sur le contenu du post avant affichage
                $content_html = nl2br(htmlspecialchars($post['content'] ?? 'Contenu non disponible.'));
                echo Utility::censurerMots($content_html); 
                ?>
            </div>
        </article>

        <div style="margin-top: 40px;">
            <h3 class="glow-text">Répondre à ce sujet</h3>
            <form action="index.php?action=addComment&id=<?php echo $post['id']; ?>" method="POST" class="glass-card" style="padding: 20px;">
                <textarea name="content" rows="3" required placeholder="Votre réponse..."></textarea>
                <button type="submit" class="cta-button hover-glow" style="margin-top: 10px; border: none;">Envoyer</button>
            </form>
        </div>

        <div style="margin-top: 40px; margin-bottom: 60px;">
            <h3><?php echo count($comments); ?> Commentaire(s)</h3>

            <?php foreach ($comments as $comment): ?>
                <div class="glass-card comment-wrapper" data-comment-id="<?php echo $comment['id']; ?>" style="padding: 15px; margin-bottom: 15px; border-left: 3px solid hsl(var(--primary)); position: relative;">
                    
                    <?php 
                    $is_author_comment = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comment['user_id']);
                    ?>
                    
                    <div style="position: absolute; top: 10px; right: 10px; display: flex; gap: 10px;">
                        
                        <?php if ($is_author_comment): ?>
                            <button class="edit-comment-btn" data-id="<?php echo $comment['id']; ?>" 
                                style="color: #0096ff; background: none; border: none; cursor: pointer; font-weight: bold; font-size: 0.8rem; padding: 0;">Modifier</button>
                        <?php endif; ?>

                        <?php if ($is_author_comment || $is_admin): ?>
                            <a href="index.php?action=deleteComment&id=<?php echo $comment['id']; ?>&post_id=<?php echo $post['id']; ?>" 
                                style="color: #ef4444; text-decoration: none; font-weight: bold; font-size: 0.8rem;"
                                onclick="return confirm('Supprimer ce commentaire ?');">Supprimer</a>
                        <?php endif; ?>
                    </div>

                    <div style="font-size: 0.85rem; color: #888; margin-bottom: 8px;">
                        <strong>
                            <?php echo htmlspecialchars($comment['pseudo']); ?>
                            <?php if ($comment['user_id'] == $post['user_id']): ?>
                                <span class="badge-auteur">Auteur</span>
                            <?php endif; ?>
                        </strong> 
                        • <span style="color: #999;"><?php echo date('d/m H:i', strtotime($comment['created_at'])); ?></span>
                    </div>
                    
                    <div class="comment-content-display">
                        <?php 
                        $content_html = nl2br(htmlspecialchars($comment['content']));
                        echo Utility::censurerMots($content_html); 
                        ?>
                    </div>
                    
                    <div class="comment-edit-form" style="display: none; margin-top: 10px;">
                        <textarea class="edit-textarea" rows="3"><?php echo htmlspecialchars($comment['content']); ?></textarea>
                        <button class="save-comment-btn cta-button" style="margin-top: 5px; font-size: 0.8rem; padding: 5px 10px;">Enregistrer</button>
                        <button class="cancel-edit-btn cta-button-secondary" style="margin-top: 5px; font-size: 0.8rem; padding: 5px 10px;">Annuler</button>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    </main>
    <script src="assets/js/main.js"></script>
</body>
</html>