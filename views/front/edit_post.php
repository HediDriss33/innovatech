<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Éditer le Post - <?php echo htmlspecialchars($post['title']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <header class="glass-card">
        <nav class="container">
            <a href="index.php?action=forum" class="logo glow-text">InnovaTech</a>
            <a href="index.php?action=detail&id=<?php echo $post['id']; ?>" class="cta-button">Annuler et Retour</a>
        </nav>
    </header>

    
    
    <main class="container" style="margin-top: 50px;">
        <h1 class="glow-text">Éditer le Post: "<?php echo htmlspecialchars($post['title']); ?>"</h1>
        
        <form action="index.php?action=updatePost&id=<?php echo $post['id']; ?>" method="POST" class="card glass-card" style="padding: 30px;">
            
            <label for="title" style="color: white; margin-bottom: 5px; display: block;">Titre du Sujet</label>
            <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($post['title']); ?>" required>

            <label for="content" style="color: white; margin-top: 15px; margin-bottom: 5px; display: block;">Contenu</label>
            <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($post['content']); ?></textarea>

            <button type="submit" class="cta-button hover-glow" style="margin-top: 25px;">Enregistrer les modifications</button>
        </form>
    </main>

</body>
</html>