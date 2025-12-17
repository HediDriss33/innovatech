<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le sujet - InnovaTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/style_forum.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <header class="glass-card">
        <nav class="container">
            <a href="index.php?entity=forum&action=index" class="logo glow-text">InnovaTech</a>
            <a href="index.php?entity=forum&action=show&id=<?php echo $post['id']; ?>" class="cta-button">Retour au sujet</a>
        </nav>
    </header>

    <main class="container" style="margin-top: 50px;">
        <div class="form-card glass-card hover-glow" style="max-width: 800px; margin: 0 auto; padding: 30px;">
            <h1 class="glow-text" style="text-align: center; margin-bottom: 20px;">Modifier votre publication</h1>
            
            <form id="editPostForm" action="index.php?entity=forum&action=updatePost&id=<?php echo $post['id']; ?>" method="POST">
                
                <div style="margin-bottom: 20px;">
                    <label for="title" style="display: block; color: white; margin-bottom: 8px; font-weight: bold;">Titre du sujet</label>
                    <input type="text" id="title" name="title" 
                           value="<?php echo htmlspecialchars($post['title']); ?>" 
                           style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: white;" required>
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="content" style="display: block; color: white; margin-bottom: 8px; font-weight: bold;">Description détaillée</label>
                    <textarea id="content" name="content" rows="10" 
                              style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.1); background: rgba(255,255,255,0.05); color: white;" required><?php echo htmlspecialchars($post['content']); ?></textarea>
                </div>
                
                <div class="form-actions" style="display: flex; gap: 15px;">
                    <button type="submit" class="cta-button hover-glow" style="border:none; flex: 2; cursor: pointer; background: #00ff88; color: black; font-weight: bold; padding: 12px; border-radius: 8px;">
                        <i class="fas fa-save"></i> Enregistrer les modifications
                    </button>
                    <a href="index.php?entity=forum&action=show&id=<?php echo $post['id']; ?>" class="cta-button" style="background: #444; color: white; border: none; text-align: center; flex: 1; text-decoration: none; padding: 12px; border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                        Annuler
                    </a>
                </div>
            </form>
        </div>
    </main>

    <script src="assets/js/validation.js"></script>
</body>
</html>