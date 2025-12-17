<?php
<<<<<<< HEAD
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

declare(strict_types=1);

// 1. Gestion des sessions et du tampon de sortie
if (ob_get_length() === 0) ob_start();
if (session_status() === PHP_SESSION_NONE) session_start();



// 2. Chemins : remonte de 2 niveaux pour la config
$BASE_PATH = dirname(__DIR__, 2); 

// Inclusion de la base de données
require_once $BASE_PATH . '/config/db.php';

// 3. Récupération des paramètres de navigation
$entity = $_GET['entity'] ?? '';
$action = $_GET['action'] ?? 'index';

// ---------------------------------------------------------
// SECTION ROUTAGE FORUM
// ---------------------------------------------------------
if ($entity === 'forum') {
    require_once $BASE_PATH . '/controllers/ForumController.php';
    $forumController = new ForumController();

    if (method_exists($forumController, $action)) {
        $with_id = ['show', 'summarizePost', 'addComment', 'deleteComment', 'editPost', 'updatePost', 'reportPost', 'likePost'];
        $id = $_GET['id'] ?? $_POST['id'] ?? null;

        if (in_array($action, $with_id) && $id !== null) {
            if ($action === 'likePost') {
                $status = $_GET['status'] ?? $_POST['status'] ?? null;
                $forumController->likePost((int)$id, $status);
            } else {
                $forumController->$action($id);
            }
        } else {
            $forumController->$action();
        }
        exit(); 
    }
}

// ---------------------------------------------------------
// SECTION ACCUEIL PAR DÉFAUT
// ---------------------------------------------------------
$headerPath = __DIR__ . DIRECTORY_SEPARATOR . 'partials' . DIRECTORY_SEPARATOR . 'header.php';
if (file_exists($headerPath)) {
    include $headerPath;
}
?>

<link rel="stylesheet" href="assets/css/style.css">

<main class="container">
    <section class="hero" style="padding: 5rem 0; text-align: center;">
        <h1 class="glow-text" style="font-size: 3.5rem; margin-bottom: 1rem; color: #00ff88;">InnovaTech</h1>
        <p style="color: #00ff88;">Connecté en tant que : <?php echo $_SESSION['nom']; ?></p>
        
        <p style="font-size: 1.2rem; color: #ccc; max-width: 600px; margin: 0 auto 2rem;">
            La plateforme d'innovation collaborative. Découvrez nos événements et participez à la communauté.
        </p>
        
        <div style="display: flex; gap: 20px; justify-content: center;">
            <a href="index.php?entity=forum&action=index" class="cta-button hover-glow" 
               style="background: #00ff88; color: black; padding: 15px 30px; border-radius: 8px; text-decoration: none; font-weight: bold;">
               Explorer le Forum
            </a>
            
            <a href="/innova_tech/index.php?entity=event&action=list" class="cta-button-outline" 
               style="border: 1px solid #00ff88; color: #00ff88; padding: 15px 30px; border-radius: 8px; text-decoration: none;">
               Voir les Événements
            </a>
        </div>
    </section>
</main>
>>>>>>> e1e44d3 (Integration Forum)
