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

$BASE_URL_ROOT = $BASE_URL_ROOT ?? '/innova_tech/'; 
$BASE_URL = $BASE_URL_ROOT . 'views/frontend/'; 

// Détermine la couleur d'alerte directement en PHP
$alert_color = ($status === 'success') ? 'hsl(var(--primary))' : 'hsl(var(--destructive))';
$sponsors_to_display = !empty($sponsors) ? $sponsors : $all_sponsors;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title) ?> | INNOVA_TECH Admin</title>
    <link rel="stylesheet" href="<?= $BASE_URL_ROOT ?>views/frontend/assets/css/style.css"> 
    
    <style>
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        main.container {
            flex-grow: 1; 
        }
        .text-muted-warning {
             /* Ajout d'un style pour la clarté */
            color: hsl(var(--foreground-muted)); 
        }
        .data-table th, .data-table td {
            text-align: left;
            padding: 0.75rem 1rem;
        }
    </style>
</head>
<body>

<header class="glass-card">
    <nav class="container">
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=dashboard" class="logo glow-text">INNOVA_TECH ADMIN</a>
        <ul>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=dashboard" class="neon-line">Dashboard</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=event&action=index" class="neon-line">Gérer les Événements</a></li>
            <li><a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=edit" class="cta-button">Ajouter Sponsor</a></li>
        </ul>
    </nav>
</header>

<main class="container">
    <h2 class="glow-text" style="text-align: center; margin-bottom: 2rem;"><?= htmlspecialchars($title) ?></h2>

    <?php if ($status && $message): ?>
        <div class="glass-card" style="margin-bottom: 2rem; padding: 1rem; border: 2px solid <?= $alert_color ?>;">
            <?= ($status === 'success' ? '✅ Succès : ' : '❌ Erreur : ') . htmlspecialchars(urldecode($message)) ?>
        </div>
    <?php endif; ?>

    <div style="text-align: center; margin-bottom: 3rem;">
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=index" class="cta-button hover-glow tab-button <?= $action === 'index' ? 'is-active' : '' ?>" style="padding: 0.75rem 1.5rem; margin-right: 1rem;">
            Liste des Sponsors
        </a>
        <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=association" class="cta-button hover-glow tab-button <?= $action === 'association' ? 'is-active' : '' ?>" style="padding: 0.75rem 1.5rem;">
            Associer aux Événements
        </a>
    </div>
    
    <?php if ($action === 'association'): ?>
        
        <div class="glass-card form-container">
            <h3 class="text-neon mb-4">Associer des Sponsors à un Événement</h3>
            
            <form action="<?= $BASE_URL_ROOT ?>index.php" method="GET">
                <input type="hidden" name="entity" value="sponsor">
                <input type="hidden" name="action" value="association">
                
                <div class="form-group">
                    <label for="event_id_select">Sélectionner l'Événement :</label>
                    <select class="form-control" id="event_id_select" name="id" required onchange="this.form.submit()">
                        <option value="">-- Choisir un événement --</option>
                        <?php foreach ($events as $event): ?>
                            <?php $eventId = $event['id'] ?? $event['event_id'] ?? null; ?>
                            <?php if ($eventId !== null): ?>
                                <option 
                                    value="<?= htmlspecialchars((string)$eventId) ?>" 
                                    <?= ((string)$eventId) === ((string)$selected_event_id) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($event['nom_event']) ?>
                                </option>
                            <?php endif; ?>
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
                        <label style="margin-top: 1.5rem;">Sponsors disponibles à associer :</label>
                        <?php if (empty($all_sponsors)): ?>
                            <p class="text-muted-warning">Veuillez d'abord <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=edit" class="text-neon">ajouter des sponsors</a>.</p>
                        <?php else: ?>
                            <div class="sponsor-checkbox-list">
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
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <small class="text-muted-warning" style="display: block; margin-top: 0.5rem;">Cocher/décocher les sponsors. Cliquer sur "Mettre à jour" pour enregistrer les modifications.</small>
                        <?php endif; ?>
                    </div>
                    
                    <button type="submit" class="cta-button cta-button-large hover-glow" style="margin-top: 2rem;">
                        Mettre à jour les associations
                    </button>
                </form>
            <?php else: ?>
                <p class="text-neon" style="text-align: center; margin-top: 2rem;">Veuillez sélectionner un événement ci-dessus pour gérer ses sponsors associés.</p>
            <?php endif; ?>
        </div>

    <?php else: /* LISTE DES SPONSORS (action=index) */ ?>
        <?php if (empty($sponsors_to_display)): ?>
            <div class="glass-card" style="padding: 1.5rem; text-align: center; border: 1px solid hsl(var(--border));">
                <p class="text-neon">Aucun sponsor enregistré.</p>
            </div>
        <?php else: ?>
            <div style="overflow-x: auto;">
                <table class="data-table glass-card" style="width: 100%; border-collapse: separate; border-spacing: 0;">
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
                            
                            <?php 
                                $site_web_url = htmlspecialchars($sponsor['site_web'] ?? '#'); 
                                // Enlever http(s):// pour un affichage plus propre dans le tableau
                                $display_url = str_replace(['http://', 'https://'], '', $site_web_url);
                                $display_url = rtrim($display_url, '/');
                            ?>
                            <td>
                                <a href="<?= $site_web_url ?>" target="_blank" class="neon-line">
                                    <?= htmlspecialchars($display_url) ?>
                                </a>
                            </td>
                            
                            <td class="action-cell">
                                <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=edit&id=<?= $sponsor['sponsor_id'] ?>" class="cta-button-outline btn-sm">Éditer</a>
                                <a href="<?= $BASE_URL_ROOT ?>index.php?entity=sponsor&action=delete&id=<?= $sponsor['sponsor_id'] ?>" 
                                    class="cta-button-outline btn-sm" 
                                    style="color: hsl(var(--destructive)); border-color: hsl(var(--destructive));"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce sponsor ? Cette action est irréversible.')">Supprimer</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif ?>

    <?php endif ?>

</main>

<footer class="glass-card">
    <div class="container">
        <p>&copy; <?= date('Y') ?> INNOVA_TECH Admin</p>
        <div class="social-links">
            <a href="#">X</a>
            <a href="#">LinkedIn</a>
        </div>
    </div>
</footer>

<script src="<?= $BASE_URL_ROOT ?>views/frontend/assets/js/script.js" defer></script>
</body>
</html>