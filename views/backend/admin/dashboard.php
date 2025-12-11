<?php 
// Assurez-vous que les variables $BASE_URL_ROOT et $BASE_URL sont bien définies
// par le routeur index.php, comme elles le devraient.
$project_root = '/innova_tech/'; 
// Utilisation de $BASE_URL_ROOT (défini dans index.php) pour la navigation
$BASE_URL = $BASE_URL_ROOT ?? $project_root; 

// Récupération des données du contrôleur (avec des valeurs par défaut sécurisées)
$status = $status ?? ($_GET['status'] ?? null);
$message = $message ?? ($_GET['message'] ?? null);
$stats = $stats ?? [
    'total_events' => 0,
    'total_sponsors' => 0,
    'total_participants' => 0, 
];
$recent_events = $recent_events ?? []; 
$recent_registrations = $recent_registrations ?? []; 

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | INNOVA_TECH Admin</title>
    <link rel="stylesheet" href="<?= $BASE_URL_ROOT ?>views/frontend/assets/css/style.css">
</head>
<body>

<header class="glass-card">
    <nav class="container">
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=dashboard" class="logo glow-text">INNOVA_TECH ADMIN</a>
        
        <ul>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index" class="neon-line">Événements</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="neon-line">Sponsors</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=index" class="neon-line">Participations</a></li>
            <li><a href="#" class="cta-button-outline">Déconnexion</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <h1 class="glow-text">Tableau de Bord Administratif 🚀</h1>
    
    <?php if ($status && $message): ?>
        <div class="glass-card" style="margin-bottom: 2rem; padding: 1rem; border: 2px solid <?= $status === 'success' ? 'hsl(var(--primary))' : 'hsl(var(--destructive))' ?>;">
            <?= ($status === 'success' ? '✅ Succès : ' : '❌ Erreur : ') . htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="featured-content">
        
        <div class="card glass-card hover-glow">
            <h2>Événements 📅</h2>
            <p style="font-size: 2.5rem;" class="glow-text"><?= $stats['total_events'] ?? 0 ?></p>
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index" class="cta-button" style="margin-top: 1rem;">Gérer les événements</a>
        </div>

        <div class="card glass-card hover-glow">
            <h2>Sponsors 💸</h2>
            <p style="font-size: 2.5rem;" class="glow-text"><?= $stats['total_sponsors'] ?? 0 ?></p>
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="cta-button-outline" style="margin-top: 1rem;">Gérer les sponsors</a>
        </div>
        
        <div class="card glass-card hover-glow">
            <h2>Participants 👥</h2>
            <p style="font-size: 2.5rem;" class="glow-text"><?= $stats['total_participants'] ?? 0 ?></p>
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=index" class="cta-button" style="margin-top: 1rem;">Voir les participations</a>
        </div>
        
    </div>
    
    <div class="featured-content" style="grid-template-columns: 1fr;">
        <div class="card glass-card" style="margin-top: 2rem;">
            <h2>🛠️ Tâches rapides</h2>
            <div style="display: flex; gap: 1rem; margin-top: 1rem;">
                <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=edit" class="cta-button">Ajouter un Événement</a>
                <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=association" class="cta-button-outline">Associer Sponsors</a>
            </div>
        </div>
    </div>
</main>

<footer class="glass-card">
    <div class="container">
        <p>&copy; <?= date('Y') ?> INNOVA_TECH. Tous droits réservés.</p>
        <div class="social-links">
            <a href="#">X</a>
            <a href="#">LinkedIn</a>
        </div>
    </div>
</footer>

<script src="<?= $BASE_URL_ROOT ?>views/frontend/assets/js/script.js" defer></script>

</body>
</html>