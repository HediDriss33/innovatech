<?php
// 1. On inclut la connexion à la base
require_once 'db.php';

// 2. La requête SQL pour récupérer les posts ET le pseudo de l'auteur
// On veut les posts du plus récent au plus vieux (ORDER BY DESC)
$sql = "SELECT posts.*, users.pseudo 
        FROM posts 
        JOIN users ON posts.user_id = users.id 
        ORDER BY posts.created_at DESC";

// 3. On prépare et on exécute la requête via PDO
$stmt = $pdo->query($sql);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Communauté</title>
    <link rel="stylesheet" href="style.css"> </head>
<body>

    <h1>Fil d'actualité</h1>
    
    <a href="create_post.php" class="btn-create">Poster un message</a>

    <div class="posts-container">
        <?php 
        // 4. La boucle : Pour chaque post trouvé, on affiche le HTML
        foreach ($posts as $post): ?>
            
            <div class="post">
                <h2 class="post-title">
                    <?php echo htmlspecialchars($post['title']); ?>
                </h2>
                
                <p class="post-meta">
                    Publié par <strong><?php echo htmlspecialchars($post['pseudo']); ?></strong> 
                    le <?php echo $post['created_at']; ?>
                </p>
                
                <p class="post-content">
                    <?php echo nl2br(htmlspecialchars($post['content'])); ?>
                </p>
                
                <a href="post_detail.php?id=<?php echo $post['id']; ?>" class="btn-read">
                    Voir les commentaires / Répondre
                </a>
            </div>
            <hr> <?php endforeach; ?>
    </div>

</body>
</html>