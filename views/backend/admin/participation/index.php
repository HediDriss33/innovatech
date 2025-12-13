<?php
// On récupère les variables nécessaires si elles n'existent pas (définies par le contrôleur)
$title = $title ?? 'Gestion des Participations';
$participations = $participations ?? []; 
$filter = $filter ?? 'all'; 
$pending_count = $pending_count ?? 0; 

// --- DÉFINITION DU CHEMIN DES ASSETS ---
// Variable utilisée pour tous les liens (CSS, images, etc.)
// Nous la définissons ici puisque cette vue inclut le <head>
$BASE_PATH_URL = '/innova_tech/'; 
$ASSETS_URL = $BASE_PATH_URL . 'views/frontend/assets/'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> | Admin</title>
    
    <link rel="stylesheet" href="<?= $ASSETS_URL ?>css/style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>

<header class="glass-card">
    <div class="container">
        <nav style="display: flex; justify-content: space-between; align-items: center;">
            <a href="<?= $BASE_PATH_URL ?>index.php?entity=dashboard&action=index" class="logo glow-text" style="font-size: 1.5rem; text-decoration: none;">InnovaTech Admin</a>
            <ul style="list-style: none; display: flex; gap: 2.5rem; margin: 0; padding: 0;">
                <li><a href="<?= $BASE_PATH_URL ?>index.php?entity=event&action=index" class="neon-line" style="text-decoration: none;">Événements</a></li>
                <li><a href="<?= $BASE_PATH_URL ?>index.php?entity=sponsor&action=index" class="neon-line" style="text-decoration: none;">Sponsors</a></li>
                <li><a href="<?= $BASE_PATH_URL ?>index.php?entity=participation&action=index" class="neon-line" style="text-decoration: none; color: hsl(var(--primary));">Participations</a></li>
                <li><a href="<?= $BASE_PATH_URL ?>index.php?entity=user&action=logout" class="cta-button-outline" style="text-decoration: none;">Déconnexion</a></li>
            </ul>
        </nav>
    </div>
</header>
<main id="content-wrapper" class="container mt-4" style="padding-top: 100px;">
    <h2 class="glow-text mb-4" style="text-align: center;"><?= htmlspecialchars($title) ?></h2>

    <?php 
    // Affichage des messages de session
    if (isset($_SESSION['success_message'])): ?>
        <div class="alert alert-success glass-card mb-3"><?= htmlspecialchars($_SESSION['success_message']) ?></div>
        <?php unset($_SESSION['success_message']); 
    endif;
    
    if (isset($_SESSION['error_message'])): ?>
        <div class="alert alert-danger glass-card mb-3"><?= htmlspecialchars($_SESSION['error_message']) ?></div>
        <?php unset($_SESSION['error_message']); 
    endif;
    ?>
    
    <div class="glass-card mb-4 p-4 d-flex justify-content-between align-items-center">
        <h3 class="text-neon">Filtrage par Statut</h3>
        <div class="filter-controls">
            <a href="index.php?entity=participation&action=index&filter=all" class="cta-button primary-button <?= $filter === 'all' ? 'active-filter' : '' ?>">
                Toutes (<?= count($participations) ?>)
            </a>
            <a href="index.php?entity=participation&action=index&filter=pending" class="cta-button warning-button <?= $filter === 'pending' ? 'active-filter' : '' ?>">
                En Attente (<?= $pending_count ?>)
            </a>
            <a href="index.php?entity=participation&action=index&filter=approved" class="cta-button success-button <?= $filter === 'approved' ? 'active-filter' : '' ?>">
                Approuvées
            </a>
            <a href="index.php?entity=participation&action=index&filter=rejected" class="cta-button danger-button <?= $filter === 'rejected' ? 'active-filter' : '' ?>">
                Rejetées
            </a>
        </div>
    </div>
    
    <hr class="neon-divider">

    <?php if (empty($participations)): ?>
        <p class="alert alert-info glass-card">Aucune participation au statut **<?= htmlspecialchars($filter) ?>** n'est disponible.</p>
    <?php else: ?>
        <table class="data-table glass-card full-width">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Participant</th>
                    <th>Événement</th>
                    <th>Contact</th>
                    <th>Date Inscription</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($participations as $participation): ?>
                    <tr>
                        <td><?= htmlspecialchars($participation['participation_id']) ?></td>
                        <td>
                            <strong><?= htmlspecialchars($participation['prenom_participant'] . ' ' . $participation['nom_participant']) ?></strong>
                        </td>
                        <td>
                            <a href="index.php?entity=event&action=edit&id=<?= htmlspecialchars($participation['event_id']) ?>">
                                <?= htmlspecialchars($participation['nom_event'] ?? 'N/A') ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($participation['email_participant'] ?? 'N/A') ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($participation['date_inscription'])) ?></td>
                        <td>
                            <?php 
                                $status_class = match ($participation['status']) {
                                    'approved' => 'success',
                                    'pending' => 'warning',
                                    'rejected' => 'danger',
                                    default => 'secondary',
                                };
                            ?>
                            <span class="badge badge-<?= $status_class ?>"><?= htmlspecialchars(ucfirst($participation['status'])) ?></span>
                        </td>
                        <td class="action-buttons">
                            
                            <?php if ($participation['status'] !== 'approved'): ?>
                                <form action="index.php?entity=participation&action=updateStatus" method="POST" style="display:inline;">
                                    <input type="hidden" name="participation_id" value="<?= htmlspecialchars($participation['participation_id']) ?>">
                                    <input type="hidden" name="new_status" value="approved">
                                    <button type="submit" class="btn btn-sm btn-success" title="Approuver" data-action="approved">
                                        &#10003;
                                    </button>
                                </form>
                            <?php endif; ?>

                            <?php if ($participation['status'] !== 'rejected'): ?>
                                <form action="index.php?entity=participation&action=updateStatus" method="POST" style="display:inline;">
                                    <input type="hidden" name="participation_id" value="<?= htmlspecialchars($participation['participation_id']) ?>">
                                    <input type="hidden" name="new_status" value="rejected">
                                    <button type="submit" class="btn btn-sm btn-warning" title="Rejeter" data-action="rejected">
                                        &#10005;
                                    </button>
                                </form>
                            <?php endif; ?>
                            
                            <a href="index.php?entity=participation&action=delete&id=<?= htmlspecialchars($participation['participation_id']) ?>" 
                               onclick="return confirm('Supprimer définitivement cette participation ?');" 
                               class="btn btn-sm btn-danger" title="Supprimer">
                                <i class="fas fa-trash"></i>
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