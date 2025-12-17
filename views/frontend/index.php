<?php
include __DIR__ . '/partials/header.php';
/**
 * Vue : Accueil (Frontend)
 * Variables disponibles via UtilisateurC : $ROOT_PATH_INCLUDE, $BASE_URL_ROOT
 */
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>InnovaTech</title>
    <link rel="stylesheet" href="/innova_tech/views/frontend/style.css">
    <link rel="stylesheet" href="/innova_tech/views/frontend/assets/css/style.css">
</head>
<body>
    
    <?php 
    $header_path = $ROOT_PATH_INCLUDE . '/views/frontend/partials/header.php';
    if (file_exists($header_path)) {
        include $header_path;
    } else {
        // Si le header n'est pas trouvé, on affiche au moins un menu de secours pour ne pas avoir une page vide
        echo "<nav style='background:#1a1a1a; padding:20px; border-bottom:1px solid #00ff9d;'>
                <a href='/innova_tech/index.php' style='color:#00ff9d; text-decoration:none; font-weight:bold;'>InnovaTech</a>
              </nav>";
    }
    ?>

    <main class="container">
        <section class="hero">
            <h1 class="glow-text">Bienvenue sur InnovaTech</h1>
            <p>Votre portail vers l'avenir du gaming.</p>
            <a href="#" class="cta-button-large hover-glow">Découvrir</a>
        </section>

        <section class="featured-content">
            <div class="card glass-card hover-glow">
                <h2 class="glow-text">Dernières Actualités</h2>
                <p>Consultez les dernières news et mises à jour du monde du gaming.</p>
            </div>
            <div class="card glass-card hover-glow">
                <h2 class="glow-text">Tournois à Venir</h2>
                <p>Inscrivez-vous et participez à nos compétitions exclusives.</p>
            </div>
            <div class="card glass-card hover-glow">
                <h2 class="glow-text">Guides et Astuces</h2>
                <p>Améliorez vos compétences avec nos guides rédigés par des experts.</p>
            </div>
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

</body>
</html>