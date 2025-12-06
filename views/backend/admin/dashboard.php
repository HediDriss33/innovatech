<?php 
$project_root = '/innova_tech/'; 
$BASE_URL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}" . $project_root;
$status = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;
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
    <link rel="stylesheet" href="<?= $BASE_URL ?>views/frontend/assets/css/style.css">
    
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main.container {
            flex-grow: 1; 
        }
        footer.footer {
            margin-top: auto; 
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="<?= $BASE_URL ?>index.php?entity=dashboard" class="logo">INNOVA_TECH ADMIN</a>
    <div>
        <a href="<?= $BASE_URL ?>index.php?entity=event&action=index">Tous les Événements</a>
        <a href="<?= $BASE_URL ?>index.php?entity=sponsor&action=index">Tous les Sponsors</a>
        <a href="<?= $BASE_URL ?>index.php?entity=participation&action=index">Participations</a>
    </div>
</nav>

<main class="container">
    <h1 class="glow-text">Tableau de Bord Administratif 🚀</h1>
    <hr class="neon-divider">

    <?php if ($status && $message): ?>
        <div class="alert glass-card mb-4" style="border: 2px solid <?= $status === 'success' ? '#4CAF50' : '#FF4136' ?>;" role="alert">
            <?= ($status === 'success' ? '✅ ' : '❌ ') . htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <div class="stats-grid">
        
        <div class="stat-card glass-card">
            <h2>Événements 📅</h2>
            <p class="stat-number neon-text"><?= $stats['total_events'] ?? 0 ?></p>
            <a href="<?= $BASE_URL ?>index.php?entity=event&action=index" class="action-button btn-warning btn-sm">Gérer</a>
        </div>

        <div class="stat-card glass-card">
            <h2>Sponsors 💸</h2>
            <p class="stat-number neon-text"><?= $stats['total_sponsors'] ?? 0 ?></p>
            <a href="<?= $BASE_URL ?>index.php?entity=sponsor&action=index" class="action-button btn-warning btn-sm">Gérer</a>
        </div>
        
        <div class="stat-card glass-card">
            <h2>Participants 👥</h2>
            <p class="stat-number neon-text"><?= $stats['total_participants'] ?? 0 ?></p>
            <a href="<?= $BASE_URL ?>index.php?entity=participation&action=index" class="action-button btn-warning btn-sm">Gérer</a>
        </div>
        
</main>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> INNOVA_TECH Admin</p>
</footer>

<script src="<?= $BASE_URL ?>views/frontend/assets/js/script.js" defer></script>

</body>
</html>