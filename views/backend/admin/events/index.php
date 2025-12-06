<?php
global $BASE_URL, $BASE_URL_ROOT;
$status = $_GET['status'] ?? null;
$message = $_GET['message'] ?? null;
$alert_class = ($status === 'success') ? 'alert-success' : 'alert-danger';
$BASE_URL_ROOT = $BASE_URL_ROOT ?? '/innova_tech/';
$BASE_URL_ASSETS = $BASE_URL ?? $BASE_URL_ROOT . 'views/frontend/'; 
$BASE_URL = $BASE_URL_ASSETS; 
$events = $events ?? []; 
$eventCount = $eventCount ?? count($events);
$sponsorCount = $sponsorCount ?? 0;
$title = $title ?? 'Dashboard Événements | Admin';
if (empty($events) && (!isset($_GET['entity']) || strtolower($_GET['entity']) !== 'dashboard')) {
    if (isset($_GET['entity']) && strtolower($_GET['entity']) === 'event' && strtolower($_GET['action']) === 'index') {
        $events = [
            [
                'event_id' => 999,
                'nom_event' => 'Événement Simulé',
                'date_event' => '2025-12-31',
                'lieu' => 'Data Center',
                'image' => 'views/frontend/assets/img/default.png', 
                'sponsor_count' => 3,
            ],
        ];
        $eventCount = count($events);
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?></title>
    
    <link rel="stylesheet" href="<?= $BASE_URL_ASSETS ?>assets/css/style.css">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=dashboard" class="navbar-brand">INNOVA_TECH ADMIN</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="<?= $BASE_URL_ROOT ?>index.php?entity=dashboard">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index">Tous les Événements</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="container mt-4">

    <?php if ($status && $message): ?>
        <div class="alert <?= $alert_class ?> glass-card mb-4" role="alert">
            <?= ($status === 'success' ? '✅ ' : '❌ ') . htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php 
    if (isset($_GET['entity']) && strtolower($_GET['entity']) === 'dashboard'): 
    ?>
    
        <h1 class="mb-4">Tableau de Bord Administratif 🚀</h1>

        <div class="row g-4 mb-5">
            
            <div class="col-md-4">
                <div class="card bg-primary text-white shadow-lg h-100">
                    <div class="card-body">
                        <h4>Événements <i class="fas fa-calendar-alt float-end"></i></h4>
                        <p class="display-3 fw-bold"><?= $eventCount ?></p>
                        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index" class="btn btn-light btn-sm">
                            Gérer
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card bg-success text-white shadow-lg h-100">
                    <div class="card-body">
                        <p class="display-3 fw-bold"><?= $sponsorCount ?></p>
                        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="btn btn-light btn-sm">
                            Gérer
                        </a>
                    </div>
                </div>
            </div>

        <?php if ($eventCount === 0): ?>
            <div class="alert alert-warning mt-4 p-4 shadow-sm">
                <h4 class="alert-heading">Aucun événement n'est enregistré.</h4>
                <p>Veuillez <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=edit" class="alert-link">ajouter un événement</a> pour commencer.</p>
            </div>
        <?php endif; ?>

    <?php else: ?>

        <h1 class="glow-text">Gestion des Événements</h1>
        <hr class="neon-divider">

        <div class="d-flex justify-content-between mb-4">
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=edit" class="cta-button"> Ajouter un Événement</a>
        </div>

        <?php if (!empty($events)): ?>
            <table class="data-table glass-card table table-striped table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Nom</th>
                        <th>Date</th>
                        <th>Lieu</th> 
                      <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($events as $event): ?>
                    <tr class="data-row">
                        <td><?= htmlspecialchars($event['event_id']) ?></td>
                        <td>
                            <?php if (!empty($event['image'])): ?>
                                <img src="<?= htmlspecialchars($BASE_URL_ROOT . $event['image']) ?>" alt="Image de <?= htmlspecialchars($event['nom_event']) ?>" style="max-height: 50px;">
                            <?php else: ?>
                                N/A
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($event['nom_event']) ?></td>
                        <td><?= date('d/m/Y', strtotime($event['date_event'])) ?></td>
                        <td><?= htmlspecialchars($event['lieu']) ?></td> 

                        
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=edit&id=<?= htmlspecialchars($event['event_id']) ?>" 
                                    class="btn btn-warning btn-sm">Modifier</a>
                                    
                                <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=delete&id=<?= htmlspecialchars($event['event_id']) ?>" 
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet événement? Cette action est irréversible.')"
                                    class="btn btn-danger btn-sm">Supprimer</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="alert alert-info glass-card">Aucun événement n'est enregistré. Commencez par en ajouter un !</p>
        <?php endif; ?>
    <?php endif; ?>
    
</main>

<footer class="footer text-center mt-5 py-3 bg-light">
    <p>&copy; <?= date('Y') ?> INNOVA_TECH Admin</p>
</footer>

<script src="<?= $BASE_URL_ASSETS ?>assets/js/script.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>