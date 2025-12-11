<?php
global $BASE_URL_ROOT;

// Récupération des données passées par le contrôleur
$sponsor = $sponsor ?? null; 
$is_editing = !empty($sponsor['sponsor_id']);
$title = $is_editing ? "Éditer le Sponsor : " . htmlspecialchars($sponsor['nom_sponsor'] ?? 'N/A') : "Créer un Nouveau Sponsor ➕";
$action_url = $BASE_URL_ROOT . 'index.php?entity=sponsor&action=save';
$BASE_URL_ROOT = $BASE_URL_ROOT ?? '/innova_tech/'; 

// Récupération et nettoyage des erreurs/anciens posts de la session
$errors = $_SESSION['errors'] ?? [];
$old_post = $_SESSION['old_post'] ?? [];
if (!empty($_SESSION['errors'])) unset($_SESSION['errors']);
if (!empty($_SESSION['old_post'])) unset($_SESSION['old_post']);

// Fonction utilitaire pour pré-remplir les champs
$getValue = function($key, $default = '') use ($sponsor, $old_post, $is_editing) {
    if (isset($old_post[$key])) {
        return htmlspecialchars($old_post[$key]);
    }
    if ($is_editing && isset($sponsor[$key])) {
        if ($key === 'montant_sponsor' && is_numeric($sponsor[$key])) {
            return htmlspecialchars(number_format($sponsor[$key], 2, '.', '')); 
        }
        return htmlspecialchars($sponsor[$key]);
    }
    return htmlspecialchars($default);
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | INNOVA_TECH</title>
    <link rel="stylesheet" href="<?= $BASE_URL_ROOT ?>views/frontend/assets/css/style.css"> 
    
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main.container {
            flex-grow: 1; 
        }
    </style>
</head>
<body>

<header class="glass-card">
    <nav class="container">
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=dashboard" class="logo glow-text">INNOVA_TECH ADMIN</a>
        <ul>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=dashboard" class="neon-line">Dashboard</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="neon-line">Gérer les Sponsors</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index" class="cta-button-outline">Événements</a></li>
        </ul>
    </nav>
</header>

<main class="container" style="max-width: 800px; margin-top: 3rem;">
    <h1 class="glow-text mb-4" style="text-align: center;"><?= $title ?></h1>
    
    <?php if (!empty($errors)): ?>
        <div class="glass-card" style="margin-bottom: 2rem; padding: 1rem; border: 2px solid hsl(var(--destructive));">
            <h4 class="text-neon" style="color: hsl(var(--destructive)); margin-bottom: 0.5rem;">❌ Erreurs de Validation :</h4>
            <ul style="list-style-type: disc; margin-left: 1.5rem;">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-container glass-card" style="padding: 2rem;">
        
        <form id="sponsorForm" action="<?= $action_url ?>" method="POST" enctype="multipart/form-data">
            
            <?php if ($is_editing): ?>
                <input type="hidden" name="sponsor_id" value="<?= $getValue('sponsor_id') ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="nom_sponsor">Nom du Sponsor <span class="text-neon" style="color: hsl(var(--destructive));">*</span></label>
                <input type="text" id="nom_sponsor" name="nom_sponsor" class="form-control" required value="<?= $getValue('nom_sponsor') ?>">
            </div>

            <div class="form-group">
                <label for="site_web">Site Web <span class="text-neon" style="color: hsl(var(--destructive));">*</span></label>
                <input type="url" id="site_web" name="site_web" class="form-control" required placeholder="Ex: https://www.exemple.com" value="<?= $getValue('site_web') ?>">
            </div>
            
            <div class="form-group">
                <label for="montant_sponsor">Montant du Sponsoring (€)</label>
                <input type="number" id="montant_sponsor" name="montant_sponsor" class="form-control" step="0.01" value="<?= $getValue('montant_sponsor', '0.00') ?>">
            </div>
            
            <div style="display: flex; justify-content: space-between; margin-top: 2rem;">
                <button type="submit" class="cta-button cta-button-large hover-glow">
                    <?= $is_editing ? "💾 Mettre à jour le Sponsor" : "➕ Enregistrer le Sponsor" ?>
                </button>
                
                <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="cta-button-outline cta-button-large">
                    Retour à la Liste
                </a>
            </div>
        </form>
    </div>
</main>

<footer class="glass-card">
    <div class="container">
        <p>&copy; <?php echo date('Y'); ?> INNOVA_TECH Admin</p>
        <div class="social-links">
            <a href="#">X</a>
            <a href="#">LinkedIn</a>
        </div>
    </div>
</footer>

<script src="<?= $BASE_URL_ROOT ?>views/frontend/assets/js/script.js" defer></script>
</body>
</html>