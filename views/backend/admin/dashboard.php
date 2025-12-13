<?php 
$project_root = '/innova_tech/'; 
$BASE_URL_ROOT = $BASE_URL_ROOT ?? $project_root; 

$status = $status ?? ($_GET['status'] ?? null);
$message = $message ?? ($_GET['message'] ?? null);
$stats = $stats ?? [
    'total_events' => 0,
    'total_sponsors' => 0,
    'total_participations' => 0, 
    'pending_registrations' => 0, 
];
$recent_events = $recent_events ?? []; 
$recent_registrations = $recent_registrations ?? []; 
$monthly_evolution = $monthly_evolution ?? []; 

$chart_labels = [];
$chart_data = [];
if (!empty($monthly_evolution)) {
    foreach ($monthly_evolution as $month_year => $count) { 
        $date_object = DateTime::createFromFormat('Y-m', $month_year);
        
        if ($date_object !== false) {
            $month_label = $date_object->format('M Y');
            $chart_labels[] = '"' . htmlspecialchars($month_label) . '"';
            $chart_data[] = $count;
        }
    }
}
$chart_labels_js = '[' . implode(', ', $chart_labels) . ']';
$chart_data_js = '[' . implode(', ', $chart_data) . ']';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'Dashboard') ?> | INNOVA_TECH Admin</title>
    <link rel="stylesheet" href="<?= $BASE_URL_ROOT ?>views/frontend/assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <style>
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }
        .stats-grid .card {
            text-align: center;
        }
        .recent-list-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(45%, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        .list-item {
            padding: 0.75rem;
            margin-bottom: 0.5rem;
            border-radius: 8px;
            background-color: rgba(255, 255, 255, 0.05);
            border-left: 3px solid hsl(var(--primary));
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .list-item.pending {
            border-left-color: hsl(var(--destructive));
        }
    </style>
</head>
<body>
<?php
?>
<header class="glass-card">
    <nav class="container">
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=dashboard" class="logo glow-text">INNOVA_TECH ADMIN</a>
        
        <ul>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index" class="neon-line">Événements</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="neon-line">Sponsors</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=index" class="neon-line">Participations</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=user&action=logout" class="cta-button-outline">Déconnexion</a></li> 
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

    <div class="stats-grid">
        
        <div class="card glass-card hover-glow">
            <h2>Événements 📅</h2>
            <p style="font-size: 2.5rem;" class="glow-text"><?= $stats['total_events'] ?? 0 ?></p>
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index" class="cta-button" style="margin-top: 1rem;">Gérer</a>
        </div>

        <div class="card glass-card hover-glow">
            <h2>Sponsors 💸</h2>
            <p style="font-size: 2.5rem;" class="glow-text"><?= $stats['total_sponsors'] ?? 0 ?></p>
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="cta-button-outline" style="margin-top: 1rem;">Gérer</a>
        </div>
        
        <div class="card glass-card hover-glow">
            <h2>Participants Totaux 👥</h2>
            <p style="font-size: 2.5rem;" class="glow-text"><?= $stats['total_participations'] ?? 0 ?></p>
            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=index" class="cta-button" style="margin-top: 1rem;">Voir</a>
        </div>

        
    </div>
    <div class="recent-list-section">
        
        <div class="card glass-card">
            <h2>Événements Récents</h2>
            <?php if (!empty($recent_events)): ?>
                <?php foreach ($recent_events as $event): 
                    $event_date_str = $event['date_event'] ? date('d/m/Y', strtotime($event['date_event'])) : 'Date inconnue';
                ?>
                    <div class="list-item">
                        <span>
                            <strong><?= htmlspecialchars($event['nom_event']) ?></strong>
                            <br>
                            <small>Le <?= $event_date_str ?> (<?= $event['participation_count'] ?? 0 ?> inscrits)</small>
                        </span>
                        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=edit&id=<?= $event['event_id'] ?>" class="cta-button-outline" style="padding: 0.2rem 0.6rem; font-size: 0.8rem;">Modifier</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucun événement récent à afficher. (Vérifiez qu'un événement futur existe dans la base de données.)</p>
            <?php endif; ?>
        </div>
        
        <div class="card glass-card">
            <h2>Nouvelles Inscriptions</h2>
            <?php if (!empty($recent_registrations)): ?>
                <?php foreach ($recent_registrations as $reg): 
                    $is_pending = ($reg['status'] ?? 'approved') === 'pending';
                ?>
                    <div class="list-item <?= $is_pending ? 'pending' : '' ?>">
                        <span>
                            <strong><?= htmlspecialchars($reg['email_participant'] ?? 'N/A') ?></strong>
                            <br>
                            <small>Pour l'événement ID: <?= $reg['event_id'] ?? 'N/A' ?> (Statut: **<?= htmlspecialchars(ucfirst($reg['status'] ?? 'N/A')) ?>**)</small>
                        </span>
                        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=edit&id=<?= $reg['participation_id'] ?>" 
                            class="cta-button" 
                            style="padding: 0.2rem 0.6rem; font-size: 0.8rem; <?= $is_pending ? 'background-color: hsl(var(--destructive));' : '' ?>">
                            <?= $is_pending ? 'Voir' : 'Détails' ?>
                        </a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucune nouvelle inscription à afficher.</p>
            <?php endif; ?>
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

<?php if (!empty($monthly_evolution)): ?>
<script>
    const ctx = document.getElementById('participationChart').getContext('2d');
    const labels = <?= $chart_labels_js ?>;
    const data = <?= $chart_data_js ?>;
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Nombre de Participations',
                data: data,
                backgroundColor: 'rgba(54, 162, 235, 0.5)',
                borderColor: 'hsl(var(--primary))',
                borderWidth: 2,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: 'rgba(255, 255, 255, 0.7)'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                },
                x: {
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.7)'
                    },
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
</script>
<?php endif; ?>

<script src="<?= $BASE_URL_ROOT ?>views/frontend/assets/js/script.js" defer></script>

</body>
</html>