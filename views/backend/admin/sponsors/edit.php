<?php
global $BASE_URL_ROOT;
$sponsor = $sponsor ?? null; 
$is_editing = !empty($sponsor['sponsor_id']);
$title = $is_editing ? "Éditer le Sponsor : " . htmlspecialchars($sponsor['nom_sponsor'] ?? 'N/A') : "Créer un Nouveau Sponsor ";
$action_url = $BASE_URL_ROOT . 'index.php?entity=sponsor&action=save';
$errors = $_SESSION['errors'] ?? [];
$old_post = $_SESSION['old_post'] ?? [];
if (!empty($_SESSION['errors'])) unset($_SESSION['errors']);
if (!empty($_SESSION['old_post'])) unset($_SESSION['old_post']);
$getValue = function($key, $default = '') use ($sponsor, $old_post, $is_editing) {
    if (isset($old_post[$key])) {
        return htmlspecialchars($old_post[$key]);
    }
    if ($is_editing && isset($sponsor[$key])) {
        if ($key === 'montant_sponsor') {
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
</head>
<body>

<main class="container mt-4">
    <h1 class="glow-text mb-4"><?= $title ?></h1>
    <hr class="neon-divider">

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger glass-card mb-4">
            <h4 class="alert-heading">Erreurs de Validation :</h4>
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-container glass-card">
        
        <form id="sponsorForm" action="<?= $action_url ?>" method="POST" enctype="multipart/form-data">
            
            <?php if ($is_editing): ?>
                <input type="hidden" name="sponsor_id" value="<?= $getValue('sponsor_id') ?>">
            <?php endif; ?>

            <div class="form-group">
                <label for="nom_sponsor">Nom du Sponsor <span style="color: #FF4136;">*</span></label>
                <input type="text" id="nom_sponsor" name="nom_sponsor" class="form-control" required value="<?= $getValue('nom_sponsor') ?>">
            </div>

            <div class="form-group">
                <label for="site_web">Site Web <span style="color: #FF4136;">*</span></label>
                <input type="url" id="site_web" name="site_web" class="form-control" required placeholder="Ex: https://www.exemple.com" value="<?= $getValue('site_web') ?>">
            </div>
            
            <div class="form-group">
                <label for="montant_sponsor">Montant du Sponsoring </label>
                <input type="number" id="montant_sponsor" name="montant_sponsor" class="form-control" step="0.01" value="<?= $getValue('montant_sponsor', '0.00') ?>">

            <div class="d-flex justify-content-between mt-4">
                <button type="submit" class="cta-button">
                    <?= $is_editing ? "Mettre à jour le Sponsor" : "Enregistrer le Sponsor" ?>
                </button>
                <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="action-button btn-secondary">
                    Annuler
                </a>
            </div>
        </form>
    </div>
</main>
<footer class="footer">
    <p>&copy; <?php echo date('Y'); ?> INNOVA_TECH Admin</p>
</footer>
</body>
</html>