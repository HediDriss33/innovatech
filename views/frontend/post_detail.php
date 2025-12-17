<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($post['title'] ?? 'Détail du Post'); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style_forum.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body style="background-color: #0b0f1a; color: white;">

    <?php 
    if (!$post) {
        header('Location: index.php?entity=forum&action=index');
        exit;
    }
    require_once __DIR__ . '/../../models/Utility.php';
    
    // Récupération sécurisée des infos de session et du post
    // On vérifie plusieurs clés possibles pour l'ID utilisateur
    $current_user_id = $_SESSION['id_utilisateur'] ?? $_SESSION['user_id'] ?? null;
    $post_author_id = $post['user_id'] ?? $post['id_utilisateur'] ?? null;
    
    $is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
    $is_author = ($current_user_id && $post_author_id && $current_user_id == $post_author_id);
    
    // Configuration des URLs et styles de suppression
    $delete_url = "index.php?entity=forum&action=deleteMyPost&id={$post['id']}";
    $confirmation = $is_admin ? 'Êtes-vous sûr de vouloir SUPPRIMER ce post ? (ACTION ADMIN)' : 'Êtes-vous sûr de vouloir SUPPRIMER VOTRE post ?';
    $btn_style = $is_admin ? 'background-color: rgba(239, 68, 68, 0.1); border: 1px solid #ef4444; color: #ef4444;' : 'background-color: rgba(0, 150, 255, 0.1); border: 1px solid #0096ff; color: #0096ff;';
    ?>

    <header class="glass-card">
        <nav class="container" style="display: flex; justify-content: space-between; align-items: center; padding: 15px;">
            <a href="index.php?entity=forum&action=index" class="logo glow-text" style="text-decoration: none; font-weight: bold; font-size: 1.5rem; color: #00ff88;">InnovaTech</a>
            <a href="index.php?entity=forum&action=index" class="cta-button" style="text-decoration: none; background: #00ff88; color: black; padding: 8px 15px; border-radius: 5px; font-weight: bold;">Retour au Forum</a>
        </nav>
    </header>

    <main class="container">
        
        <article class="card glass-card" style="margin-top: 20px; padding: 30px; position: relative; background: rgba(255,255,255,0.05); border-radius: 15px;">
            
            <div style="position: absolute; top: 20px; right: 20px; display: flex; gap: 10px;">
                <?php if ($is_author): ?>
                     <a href="index.php?entity=forum&action=editPost&id=<?php echo $post['id']; ?>"
                        class="btn-edit" 
                        style="padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; background-color: rgba(0, 150, 255, 0.1); border: 1px solid #0096ff; color: #0096ff;">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                <?php endif; ?>

                <?php if ($is_admin || $is_author): ?>
                    <a href="<?php echo $delete_url; ?>"
                       class="btn-delete" 
                       onclick="return confirm('<?php echo $confirmation; ?>')"
                       style="padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; <?php echo $btn_style; ?>">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                <?php endif; ?>

                <form action="index.php?entity=forum&action=reportPost&id=<?php echo $post['id']; ?>" method="POST" style="display:inline-block;">
                    <input type="hidden" name="reason" value="Contenu inapproprié">
                    <button type="submit" class="btn-report" style="padding: 8px 15px; border-radius: 8px; font-weight: 700; font-size: 0.9rem; background:transparent; border:1px solid orange; color:orange; cursor:pointer;">🚩 Signaler</button>
                </form>
            </div>

            <?php if (isset($_GET['reported'])): ?>
                <div style="background: rgba(255, 165, 0, 0.2); color: orange; padding: 10px; border-radius: 8px; margin-bottom: 20px; border: 1px solid orange;">
                    ✅ Merci. Ce post a été signalé aux modérateurs.
                </div>
            <?php endif; ?>

            <h1 style="color: #00ff88; margin-top: 0; margin-right: 350px;">
                <?php echo htmlspecialchars($post['title'] ?? 'Titre non trouvé'); ?>
            </h1>
            
            <div class="post-meta" style="border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center;">
                <div>
                    Posté par <strong style="color:white;"><?php echo htmlspecialchars($post['pseudo'] ?? 'Inconnu'); ?></strong>
                    <br>
                    <span style="font-size: 0.9rem; color: #ccc;">Publié le <?php echo date('d/m/Y à H:i', strtotime($post['created_at'] ?? 'now')); ?></span>
                </div>
                
                <button class="like-button <?php echo (isset($hasLiked) && $hasLiked) ? 'active' : ''; ?>" 
                        data-post-id="<?php echo $post['id']; ?>" 
                        style="background: none; border: none; cursor: pointer; color: #ccc; display: flex; align-items: center;">
                    <i class="<?php echo (isset($hasLiked) && $hasLiked) ? 'fas' : 'far'; ?> fa-heart" style="font-size: 1.8rem; color: #ff4757;"></i>
                    <span class="like-count" style="margin-left: 10px; font-size: 1.5rem; color: white;"><?php echo $post['likes_count'] ?? 0; ?></span>
                </button>
            </div>

            <div class="post-content" style="font-size: 1.1rem; line-height: 1.6; margin-bottom: 25px;">
                <?php 
                $content_html = nl2br(htmlspecialchars($post['content'] ?? 'Contenu non disponible.'));
                echo Utility::censurerMots($content_html); 
                ?>
            </div>

            <div class="ai-summary-section" style="border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
                <button id="summarize-btn" data-post-id="<?php echo $post['id']; ?>" 
                        class="cta-button" 
                        style="background: linear-gradient(45deg, #8a2be2, #00d4ff) !important; color: white !important; border: none !important; padding: 12px 20px !important; cursor: pointer !important; display: flex; align-items: center; gap: 10px; font-weight: bold; border-radius: 8px;">
                    <i class="fas fa-robot"></i> Résumer avec l'IA
                </button>
                
                <div id="ai-summary-container" class="glass-card" style="display: none; margin-top: 15px; padding: 20px; border: 1px dashed #8a2be2; background: rgba(138, 43, 226, 0.05);">
                    <h3 style="color: #8a2be2; margin-top: 0; font-size: 1rem;"><i class="fas fa-magic"></i> Résumé</h3>
                    <p id="ai-summary-content" style="color: #eee; font-style: italic; font-size: 0.95rem; line-height: 1.5;"></p>
                </div>
            </div>
        </article>

        <div style="margin-top: 40px;">
            <h3 class="glow-text" style="color: #00ff88;">Répondre à ce sujet</h3>
            <form action="index.php?entity=forum&action=addComment&id=<?php echo $post['id']; ?>" method="POST" class="glass-card" style="padding: 20px; background: rgba(255,255,255,0.05); border-radius: 10px;">
                <textarea name="content" rows="3" required placeholder="Votre réponse..." style="width: 100%; background: rgba(0,0,0,0.2); border: 1px solid #444; color: white; padding: 10px; border-radius: 5px; margin-bottom: 10px;"></textarea>
                <button type="submit" class="cta-button hover-glow" style="background: #00ff88; color: black; border: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; cursor: pointer;">Envoyer</button>
            </form>
        </div>

        <div style="margin-top: 40px; margin-bottom: 60px;">
            <h3><?php echo count($comments); ?> Commentaire(s)</h3>

            <?php foreach ($comments as $comment): ?>
                <div class="glass-card comment-wrapper" data-comment-id="<?php echo $comment['id']; ?>" style="padding: 15px; margin-bottom: 15px; border-left: 3px solid #00ff88; position: relative; background: rgba(255,255,255,0.03);">
                    
                    <?php 
                    // Sécurité pour l'ID auteur du commentaire
                    $comment_uid = $comment['id_utilisateur'] ?? $comment['id'] ?? null;
                    $is_author_comment = ($current_user_id && $comment_uid && $current_user_id == $comment_uid);
                    ?>
                    
                    <div style="position: absolute; top: 10px; right: 10px; display: flex; gap: 10px;">
                        <?php if ($is_author_comment || $is_admin): ?>
                            <a href="index.php?entity=forum&action=deleteComment&id=<?php echo $comment['id']; ?>&post_id=<?php echo $post['id']; ?>" 
                                style="color: #ef4444; text-decoration: none; font-weight: bold; font-size: 0.8rem;"
                                onclick="return confirm('Supprimer ce commentaire ?');">Supprimer</a>
                        <?php endif; ?>
                    </div>

                    <div style="font-size: 0.85rem; color: #888; margin-bottom: 8px;">
                        <strong>
                            <?php echo htmlspecialchars($comment['pseudo'] ?? 'Anonyme'); ?>
                            <?php if ($comment_uid && $post_author_id && $comment_uid == $post_author_id): ?>
                                <span style="background: #00ff88; color: black; padding: 2px 5px; border-radius: 4px; font-size: 0.7rem; margin-left: 5px;">Auteur</span>
                            <?php endif; ?>
                        </strong> 
                        • <span style="color: #999;"><?php echo date('d/m H:i', strtotime($comment['created_at'] ?? 'now')); ?></span>
                    </div>
                    
                    <div class="comment-content-display">
                        <?php 
                        $comment_text = nl2br(htmlspecialchars($comment['content'] ?? ''));
                        echo Utility::censurerMots($comment_text); 
                        ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- Like AJAX ---
        const likeBtn = document.querySelector('.like-button');
        if(likeBtn) {
            likeBtn.addEventListener('click', function() {
                const postId = this.getAttribute('data-post-id');
                const status = this.classList.contains('active') ? 'unlike' : 'like';
                const icon = this.querySelector('i');
                
                fetch(`index.php?entity=forum&action=likePost&id=${postId}&status=${status}`)
                    .then(response => response.json())
                    .then(data => {
                        if(data.success) {
                            this.classList.toggle('active');
                            if(this.classList.contains('active')) {
                                icon.classList.replace('far', 'fas');
                            } else {
                                icon.classList.replace('fas', 'far');
                            }
                            this.querySelector('.like-count').textContent = data.likes;
                        }
                    })
                    .catch(err => console.error("Erreur like:", err));
            });
        }

        // --- Résumé IA ---
        const summaryBtn = document.getElementById('summarize-btn');
        if(summaryBtn) {
            summaryBtn.addEventListener('click', function() {
                const postId = this.getAttribute('data-post-id');
                const container = document.getElementById('ai-summary-container');
                const content = document.getElementById('ai-summary-content');
                
                this.disabled = true;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Analyse en cours...';
                
                fetch(`index.php?entity=forum&action=summarizePost&id=${postId}`)
                    .then(response => response.json())
                    .then(data => {
                        container.style.display = 'block';
                        content.textContent = data.summary || "Impossible de générer un résumé.";
                        this.disabled = false;
                        this.innerHTML = '<i class="fas fa-robot"></i> Résumer avec l\'IA';
                    })
                    .catch(err => {
                        this.disabled = false;
                        this.innerHTML = '<i class="fas fa-robot"></i> Erreur';
                    });
            });
        }
    });
    </script>
</body>
</html>