<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau Sujet - InnovaTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header class="glass-card">
        <nav class="container">
            <a href="index.php?action=forum" class="logo glow-text">InnovaTech</a>
        </nav>
    </header>

    <main>
        <div class="form-card glass-card hover-glow">
            <h1 style="text-align: center; margin-bottom: 10px;">Posez votre question</h1>
            
            <form action="index.php?action=storePost" method="POST" id="createPostForm">
                <div>
                    <label for="title">Titre du sujet</label>
                    <input type="text" id="title" name="title" placeholder="Ex: Comment centrer une div ?">
                </div>

                <div style="margin-top: 20px;">
                    <label for="content">Votre message</label>
                    <textarea id="content" name="content" rows="6" placeholder="Expliquez votre problème..."></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="cta-button hover-glow" style="border:none; flex: 1;">Publier</button>
                    <a href="index.php?action=forum" class="cta-button" style="background: #6c757d; color: white; border: none; text-align: center;">Annuler</a>
                </div>
            </form>
        </div>
    </main>

    <script src="assets/js/validation.js"></script>
</body>
</html>