<?php
$title = $title ?? 'Rapport des Participants à l\'événement';
$participants = $participants ?? []; 
$event = $event ?? ['nom_event' => 'Événement Inconnu'];
$total_participants_event = $total_participants_event ?? 0;
$BASE_URL_ASSETS = $BASE_URL_ASSETS ?? "/innova_tech/";  
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> | INNOVA_TECH Admin</title>
    <link rel="stylesheet" href="<?= $BASE_URL_ASSETS ?>assets/css/style.css"> 
</head>
<body>
    
<main id="content-wrapper" class="container mt-4">
    <h2 class="glow-text mb-4" style="text-align: center;"><?= htmlspecialchars($title) ?></h2>

    <div class="glass-card mb-4" style="text-align: center; padding: 15px;">
        <h3 class="neon-text">Aperçu de l'événement: <?= htmlspecialchars($event['nom_event']) ?></h3>
        <p>Total de participants **approuvés** : <strong><?= htmlspecialchars($total_participants_event) ?></strong></p>
        <a href="index.php?entity=event&action=index" class="cta-button primary-button">Retour à la Gestion des Événements</a>
    </div>
    
    <hr class="neon-divider">

    <?php if (empty($participants)): ?>
        <p class="alert alert-info glass-card">Aucun participant approuvé n'est enregistré pour cet événement.</p>
    <?php else: ?>
        <table class="data-table glass-card full-width">
            <thead>
                <tr>
                    <th>ID Part.</th>
                    <th>Nom & Prénom</th>
                    <th>Email</th>
                    <th>Téléphone</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($participants as $participant): ?>
                    <tr>
                        <td><?= htmlspecialchars($participant['participation_id']) ?></td>
                        <td><?= htmlspecialchars($participant['prenom_participant'] . ' ' . $participant['nom_participant']) ?></td>
                        <td><?= htmlspecialchars($participant['email_participant']) ?></td>
                        <td><?= htmlspecialchars($participant['telephone_participant'] ?? 'N/A') ?></td>
                        <td><span class="badge badge-<?= ($participant['status'] === 'approved' ? 'success' : 'warning') ?>"><?= htmlspecialchars($participant['status']) ?></span></td>
                        <td>
                            <a href="index.php?entity=participation&action=delete&id=<?= htmlspecialchars($participant['participation_id']) ?>" 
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