<?php
global $BASE_URL, $BASE_URL_ROOT;
$title = $title ?? 'Gestion des Participations';
$total_participations = $total_participations ?? 0;
$participations_list = $participations_list ?? []; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> | INNOVA_TECH Admin</title>
    
    <link rel="stylesheet" href="<?= $BASE_URL ?>assets/css/style.css"> 
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=dashboard" class="navbar-brand">INNOVA_TECH ADMIN</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link" href="<?= $BASE_URL_ROOT ?>index.php?entity=dashboard">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index">Événements</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index">Sponsors</a></li>
                <li class="nav-item"><a class="nav-link active" aria-current="page" href="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=index">Participations</a></li>
            </ul>
        </div>
    </div>
</nav>

    
<main id="content-wrapper" class="container mt-4">
    <h2 class="glow-text mb-4" style="text-align: center;"><?= htmlspecialchars($title) ?></h2>

    <div class="glass-card mb-4" style="text-align: center; padding: 20px;">
        <p>Total de participations enregistrées : <strong><?= htmlspecialchars($total_participations) ?></strong></p>
    </div>
    
    <hr class="neon-divider">

    <h3 class="glow-text mb-3" style="text-align: center;">Liste Complète des Participants</h3>
    
    <?php if (empty($participations_list)): ?>
        <p class="alert alert-info glass-card">Aucune participation n'est enregistrée.</p>
    <?php else: ?>
        <table class="data-table glass-card table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID Part.</th>
                    <th>Événement (ID)</th> <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Date Inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                foreach ($participations_list as $participation): ?>
                    <tr>
                        <td><?= htmlspecialchars($participation['participation_id']) ?></td>
                        <td>
                            <br>
                            <?= htmlspecialchars($participation['nom_event'] ?? 'N/A') ?>*
                        </td>
                        <td><?= htmlspecialchars($participation['prenom_participant'] . ' ' . $participation['nom_participant']) ?></td>
                        <td><?= htmlspecialchars($participation['email_participant']) ?></td>
                        <td><?= htmlspecialchars($participation['telephone'] ?? 'N/A') ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($participation['date_inscription'])) ?></td>
                        <td>
                            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=participation&action=delete&id=<?= htmlspecialchars($participation['participation_id']) ?>" 
                                onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette participation ?');" 
                                class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</main>

<footer class="footer text-center mt-5 py-3 bg-light">
    <p>&copy; <?= date('Y') ?> INNOVA_TECH Admin</p>
</footer>

<script src="<?= $BASE_URL ?>assets/js/script.js" defer></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>