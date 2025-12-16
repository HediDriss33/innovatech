<?php
// Inclure le contrôleur JeuC et la classe IARecommender
require_once(__DIR__ . '/../../Controller/JeuC.php');
require_once(__DIR__ . '/../../Controller/IARecommender.php');

$jeuC = new JeuC();
$recommender = new IARecommender();

// Récupération de la liste des jeux sous forme de tableau
$listJeuxStmt = $jeuC->listJeux();
$listJeux = $listJeuxStmt->fetchAll(PDO::FETCH_ASSOC);

// Générer les recommandations globales IA (basées sur catégorie + feedback)
$recommendedGames = $recommender->recommendGames($listJeux);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnovaTech - Liste des Jeux</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { position: relative; }

        /* Feedback floating button */
        .feedback-float-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1000;
            background: var(--gradient-primary);
            color: hsl(var(--primary-foreground)) !important;
            padding: 15px 20px;
            border-radius: 50%;
            font-size: 1.5rem;
            box-shadow: 0 0 10px hsla(var(--primary), 0.7);
            transition: transform 0.3s, box-shadow 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
        }
        .feedback-float-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 0 20px hsla(var(--primary), 1);
        }

        /* IA Recommendations Sidebar */
        .ia-recom-sidebar {
            position: fixed;
            top: 100px;
            right: 20px;
            width: 250px;
            background: rgba(255, 255, 255, 0.08);
            border-left: 3px solid hsl(var(--primary));
            border-radius: 12px;
            padding: 15px 20px;
            color: #dcdcdc;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            z-index: 999;
            font-size: 0.9rem;
        }
        .ia-recom-sidebar h3 {
            margin-top: 0;
            font-size: 1rem;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
        }
        .ia-recom-sidebar h3 i {
            margin-right: 6px;
            color: hsl(var(--primary));
        }
        .ia-recom-sidebar ul {
            list-style-type: disc;
            padding-left: 18px;
            margin: 0;
        }
        .ia-recom-sidebar li {
            margin-bottom: 6px;
            opacity: 0.95;
        }

        /* Game card adjustments */
        .game-container { margin-bottom: 20px; }
        .card { padding: 15px; border-radius: 12px; }
    </style>
</head>
<body>

<header class="glass-card glow-border">
    <nav class="container">
        <a href="#" class="logo glow-text">InnovaTech</a>
        <ul>
            <li><a href="#" class="neon-line">Accueil</a></li>
            <li><a href="#" class="neon-line">Profil</a></li>
            <li class="active"><a href="jeux.php" class="neon-line">Jeux</a></li>
            <li><a href="#" class="neon-line">Forum</a></li>
            <li><a href="#" class="neon-line">ODD</a></li>
        </ul>
        <a href="#" class="cta-button hover-glow">Rejoignez-nous</a>
    </nav>
</header>

<!-- IA Recommendations Sidebar -->
<div class="ia-recom-sidebar">
    <h3><i class="fas fa-magic"></i> Top Recommandations IA</h3>
    <ul>
        <?php foreach ($recommendedGames as $rec): ?>
            <li>
                <?= htmlspecialchars($rec['nom']) ?> 
                (<?= htmlspecialchars($rec['categorie']) ?>)
            </li>
        <?php endforeach; ?>
    </ul>
</div>

<main class="container">
    <section class="hero">
        <h1 class="glow-text">Liste de nos jeux</h1>
        <p>Préparez-vous à jouer ! Parcourez la liste complète des jeux disponibles sur InnovaTech.</p>
        <a href="#liste-jeux" class="cta-button-large hover-glow">Découvrir les Jeux</a>
    </section>

    <section class="featured-content" id="liste-jeux">

    <?php if (!empty($listJeux)): ?>
        <?php foreach ($listJeux as $jeu): ?>
            <div class="game-container">
                <div class="card glass-card hover-glow">
                    <h2 class="glow-text"><?= htmlspecialchars($jeu['titre'] ?? 'Titre Inconnu') ?></h2>
                    <p style="color: hsl(var(--primary)); font-weight: 500; margin-bottom: 10px;">
                        Catégorie : <?= htmlspecialchars($jeu['categorie'] ?? 'N/A') ?>
                    </p>
                    <p>
                        <?= htmlspecialchars(
                            substr($jeu['description'] ?? 'Pas de description.', 0, 150) .
                            (strlen($jeu['description'] ?? '') > 150 ? '...' : '')
                        ) ?>
                    </p>
                    <div style="margin-top: 15px;">
                        <a href="<?= htmlspecialchars($jeu['LienJeu'] ?? '#') ?>" class="cta-button" target="_blank" style="margin-right: 10px;">Lancer le jeu</a>
                        <a href="quiz.php" class="cta-button">Faire le Quiz</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p style="grid-column: 1 / -1; text-align: center; padding: 50px;">
            Désolé, aucun jeu n'est actuellement disponible.
        </p>
    <?php endif; ?>

    </section>
</main>

<footer class="glass-card">
    <div class="container">
        <p>&copy; 2025 InnovaTech. Tous droits réservés.</p>
        <div class="social-links">
            <a href="#">Twitter</a>
            <a href="#">Discord</a>
            <a href="#">Twitch</a>
        </div>
    </div>
</footer>

<a href="FeedBack.php" class="feedback-float-btn" title="Donner un Feedback">
    <i class="fas fa-comment-dots"></i>
</a>

</body>
</html>
