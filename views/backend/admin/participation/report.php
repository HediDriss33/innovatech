<?php

$title = $title ?? 'Rapport Complet des Participations';
$participations = $participations ?? []; 
$BASE_URL = $BASE_URL ?? "/INNOVA_TECH/frontend/"; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> | INNOVA_TECH Admin</title>
    <link rel="stylesheet" href="<?= $BASE_URL ?>assets/css/style.css"> 
</head>
<body>
    
<main id="content-wrapper" class="container mt-4">
    <h2 class="glow-text mb-4" style="text-align: center;"><?= htmlspecialchars($title) ?></h2>

    <div class="glass-card mb-4" style="text-align: center; padding: 15px;">
        <h3 class="neon-text">Aperçu</h3>
        <p>Total de participations enregistrées : <strong><?= count($participations) ?></strong></p>
        <a href="index.php?entity=participation&action=index" class="cta-button primary-button">Retour au Tableau de Bord</a>
    </div>
    
    <hr class="neon-divider">

    <?php if (empty($participations)): ?>
        <p class="alert alert-info glass-card">Aucune participation n'a encore été enregistrée dans la base de données.</p>
    <?php else: ?>
        <table class="data-table glass-card full-width">
            <thead>
                <tr>
                    <th>ID Part.</th>
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Événement</th>
                    <th>Date Événement</th>
                    <th>Date Inscription</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($participations as $participation): ?>
                    <tr>
                        <td><?= htmlspecialchars($participation['participation_id']) ?></td>
                        <td><?= htmlspecialchars($participation['prenom'] . ' ' . $participation['nom']) ?></td>
                        <td><?= htmlspecialchars($participation['email']) ?></td>
                        <td><?= htmlspecialchars($participation['nom_event'] ?? 'N/A') ?></td>
                        <td><?= date('d/m/Y', strtotime($participation['date_event'] ?? '0000-00-00')) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($participation['date_inscription'])) ?></td>
                        <td>
                            <a href="index.php?entity=participation&action=delete&id=<?= htmlspecialchars($participation['participation_id']) ?>" 
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette participation ? Cette action est irréversible.');" 
                               class="btn btn-danger btn-sm">Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</main>
</body>
</html>