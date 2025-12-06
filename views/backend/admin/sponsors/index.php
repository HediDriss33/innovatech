<?php
global $BASE_URL, $BASE_URL_ROOT; 
$action = $action ?? $_GET['action'] ?? 'index'; 
$events = $events ?? []; 
$all_sponsors = $all_sponsors ?? [];
$associated_ids = $associated_ids ?? [];
$selected_event_id = $selected_event_id ?? null;
$sponsors = $sponsors ?? [];
$title = $title ?? 'Gestion des Sponsors';
$status = $status ?? $_GET['status'] ?? null;
$message = $message ?? $_GET['message'] ?? null;
$alert_class = ($status === 'success') ? 'alert-success' : 'alert-danger';
$BASE_URL = $BASE_URL ?? '/views/frontend/'; 
$BASE_URL_ROOT = $BASE_URL_ROOT ?? '/'; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> INNOVA_TECH</title>
    <link rel="stylesheet" href="<?= $BASE_URL ?>assets/css/style.css"> 
    <style>
        .active-admin {
            background-color: #FF00FF !important;
            color: black !important;
            border-color: #FF00FF !important;
        }
        .sponsor-list {
            max-height: 250px;
            overflow-y: scroll;
            padding: 10px;
            border: 1px solid #00FFFF;
            background-color: rgba(0, 255, 255, 0.05);
            border-radius: 5px;
        }
        .sponsor-list label {
            display: block;
            margin-bottom: 5px;
            cursor: pointer;
            color: #fff;
        }
        .text-info {
            color: #00FFFF;
        }
        .text-warning {
            color: #FFD700;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=dashboard" class="logo">INNOVA_TECH ADMIN</a>
    <div>
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=dashboard">Dashboard</a>
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index">Gérer les Événements</a>
    </div>
</nav>

<div id="content-wrapper" class="container mt-4">
    <h2 class="glow-text mb-4" style="text-align: center;"><?= htmlspecialchars($title) ?></h2>

    <?php if ($status && $message): ?>
        <div class="alert <?= $alert_class ?> glass-card mb-4" role="alert">
            <?= ($status === 'success' ? '✅ ' : '❌ ') . htmlspecialchars(urldecode($message)) ?>
        </div>
    <?php endif; ?>

    <div style="text-align: center; margin-bottom: 30px;">
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=association" class="cta-button secondary-button <?= $action === 'association' ? 'active-admin' : '' ?>">Associer aux Événements</a>
    </div>
    
    <hr class="neon-divider">

    <?php if ($action === 'association'): ?>
        
        <div class="glass-card form-container">
            <h3 class="neon-text mb-3">Associer des Sponsors à un Événement</h3>
            
            <form action="<?= $BASE_URL_ROOT ?>index.php" method="GET">
                <input type="hidden" name="entity" value="sponsor">
                <input type="hidden" name="action" value="association">
                
                <div class="form-group">
                    <label for="event_id_select">Sélectionner l'Événement :</label>
                    <select class="form-control" id="event_id_select" name="id" required onchange="this.form.submit()">
                        <option value="">-- Choisir un événement --</option>
                        <?php foreach ($events as $event): ?>
                            <?php $eventId = $event['id'] ?? $event['event_id']; ?>
                            <option 
                                value="<?= htmlspecialchars((string)$eventId) ?>" 
                                <?= $eventId == $selected_event_id ? 'selected' : '' ?>>
                                <?= htmlspecialchars($event['nom_event']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </form>
            
            <?php if ($selected_event_id): ?>
                
                <form action="<?= $BASE_URL_ROOT ?>index.php" method="POST">
                    <input type="hidden" name="entity" value="sponsor">
                    <input type="hidden" name="action" value="save_association">
                    <input type="hidden" name="event_id" value="<?= htmlspecialchars((string)$selected_event_id) ?>">
                    
                    <div class="form-group">
                        <label>Sponsors disponibles à associer :</label>
                        <?php if (empty($all_sponsors)): ?>
                            <p class="text-warning">Veuillez d'abord <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=edit">ajouter des sponsors</a>.</p>
                        <?php else: ?>
                            <div class="sponsor-list">
                                <?php foreach ($all_sponsors as $sponsor): 
                                    $sponsor_id_str = (string)$sponsor['sponsor_id']; 
                                    $is_checked = in_array($sponsor_id_str, $associated_ids); 
                                    $checked_attr = $is_checked ? 'checked' : '';
                                ?>
                                    <label>
                                        <input 
                                            type="checkbox" 
                                            name="sponsors[]" 
                                            value="<?= htmlspecialchars($sponsor_id_str) ?>" 
                                            <?= $checked_attr ?> 
                                        >
                                        <?= htmlspecialchars($sponsor['nom_sponsor']) ?>
                                    </label><br>
                                <?php endforeach; ?>
                            </div>
                            <small class="text-warning">Cocher/décocher les sponsors. Cliquer sur "Mettre à jour" pour enregistrer les modifications.</small>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="cta-button" style="margin-top: 20px;">
                        Mettre à jour les associations
                    </button>
                </form>
            <?php else: ?>
                <p class="text-info">Veuillez sélectionner un événement ci-dessus pour gérer ses sponsors associés.</p>
            <?php endif; ?>
        </div>

    <?php else:  ?>
        
        <p style="text-align: right;"><a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=edit" class="cta-button">Ajouter un nouveau Sponsor</a></p>
        
        <?php 
        $sponsors_to_display = !empty($sponsors) ? $sponsors : $all_sponsors;
        ?>

        <?php if (empty($sponsors_to_display)): ?>
            <p class="alert alert-info glass-card">Aucun sponsor enregistré.</p>
        <?php else: ?>
            <table class="data-table glass-card">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Montant (€)</th>
                        <th>Site Web</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($sponsors_to_display as $sponsor): ?>
                    <tr>
                        <td><?= htmlspecialchars($sponsor['sponsor_id']) ?></td>
                        <td><?= htmlspecialchars($sponsor['nom_sponsor']) ?></td>
                        <td><?= htmlspecialchars(number_format($sponsor['montant_sponsor'] ?? 0, 2, ',', ' ')) ?></td>
                        <td><a href="<?= htmlspecialchars($sponsor['site_web']) ?>" target="_blank"><?= htmlspecialchars($sponsor['site_web']) ?></a></td>
                        <td>
                            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=edit&id=<?= $sponsor['sponsor_id'] ?>" class="action-button edit-button">Éditer</a>
                            <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=delete&id=<?= $sponsor['sponsor_id'] ?>" 
                               class="action-button delete-button" 
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce sponsor ? Cette action est irréversible.')">Supprimer</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif ?>

    <?php endif ?>

</div>

<footer class="footer">
    <p>&copy; <?= date('Y') ?> INNOVA_TECH Admin</p>
</footer>
</body>
</html>