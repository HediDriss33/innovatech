<?php
$project_root = '/innova_tech/'; 
$BASE_URL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}" . $project_root;

$event = $event ?? null; 
$is_editing = !empty($event['event_id']);
$title = $is_editing ? "Éditer l'Événement : " . htmlspecialchars($event['nom_event']) : "Créer un Nouvel Événement ✨";
$action_url = 'index.php?entity=event&action=save'; // Action est toujours 'save', l'ID détermine le create/update
if ($is_editing) {
    $action_url .= '&id=' . htmlspecialchars($event['event_id']);
}
$errors = $_SESSION['errors'] ?? [];
$old_post = $_SESSION['old_post'] ?? [];

// Nettoyer les sessions APRES les avoir utilisées
if (!empty($_SESSION['errors'])) unset($_SESSION['errors']);
if (!empty($_SESSION['old_post'])) unset($_SESSION['old_post']);

// Fonction utilitaire pour récupérer la valeur, en privilégiant old_post, puis l'événement existant, puis la valeur par défaut
$getValue = function($key, $default = '') use ($event, $old_post, $is_editing) {
    if (isset($old_post[$key])) {
        return htmlspecialchars($old_post[$key]);
    }
    if ($is_editing && isset($event[$key])) {
        // Pour les champs numériques, assurez-vous de la cohérence de la clé (nom_event vs nom)
        // Ici on suppose que le Modèle renvoie 'max_participants' et la soumission POST aussi
        return htmlspecialchars((string)($event[$key]));
    }
    return htmlspecialchars((string)$default);
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> | Admin</title>
    <link rel="stylesheet" href="<?= $BASE_URL ?>views/frontend/assets/css/style.css"> 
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

    <form 
        action="<?= $action_url ?>" 
        method="POST" 
        enctype="multipart/form-data" 
        class="glass-card p-4"
        id="event-form-client" >
        
        <?php if ($is_editing): ?>
            <input type="hidden" name="event_id" value="<?= $getValue('event_id') ?>">
                        <input type="hidden" name="existing_image_path" value="<?= $getValue('image') ?>">
        <?php endif; ?>

        <div class="form-group mb-4">
            <label for="nom_event">Nom de l'Événement:</label>
            <input 
                type="text" 
                name="nom_event" 
                id="nom_event" 
                class="form-control" 
                value="<?= $getValue('nom_event') ?>" 
                required
            >
        </div>

        <div class="form-group mb-4">
            <label for="description_event">Description:</label>
            <textarea 
                name="description_event" 
                id="description_event" 
                class="form-control" 
                rows="4" 
                required
            ><?= $getValue('description_event') ?></textarea>
        </div>

        <div class="form-group mb-4">
            <label for="date_event">Date de l'Événement:</label>
            <input 
                type="date" 
                name="date_event" 
                id="date_event" 
                class="form-control" 
                value="<?= $getValue('date_event') ?>" 
                required
            >
        </div>

        <div class="form-group mb-4">
            <label for="lieu_event">Lieu:</label>
            <input 
                type="text" 
                name="lieu" 
                id="lieu_event" 
                class="form-control" 
                value="<?= $getValue('lieu') ?>" 
                required
            >
        </div>
        
        <div class="form-group mb-4">
            <label for="max_participants">Capacité Maximale des Participants:</label>
            <input 
                type="number" 
                name="max_participants" 
                id="max_participants" 
                class="form-control" 
                value="<?= $getValue('max_participants', 0) ?>" 
                min="0"
                required
            >
            <small class="form-text text-muted">Mettez 0 pour une capacité illimitée. Doit être un nombre entier positif.</small>
        </div>
                <div class="form-group mb-4">
            <label for="image">Image de l'Événement :</label>
            <input type="file" name="image" id="image" class="form-control-file">
            
            <?php if ($is_editing && $event['image']): ?>
                <p class="text-muted mt-2">
                    Image actuelle : 
                    <img src="<?= htmlspecialchars($event['image']) ?>" alt="Image actuelle" style="max-height: 50px; display: block;">
                    <small>Laissez vide pour conserver.</small>
                </p>
            <?php elseif ($is_editing): ?>
                <p class="text-muted mt-2">Aucune image enregistrée actuellement.</p>
            <?php endif; ?>
        </div>

        <div class="button-group">
            <button type="submit" class="cta-button"><?= $is_editing ? "Mettre à Jour l'Événement" : "Ajouter l'Événement" ?></button>
            <a href="index.php?entity=event&action=dashboard" class="action-button btn-secondary">Annuler</a>
        </div>
    </form>
</main>

<script src="<?= $BASE_URL ?>views/frontend/assets/js/script.js" defer></script>

</body>
</html>