<?php
// Utilisation de require_once pour les fichiers de classe
require_once(__DIR__ . '/../../Controller/FeedbackC.php'); 

$feedbackC = new FeedbackC();

$sort_order = $_GET['sort'] ?? '';

// 1. Logique de tri
if ($sort_order === 'note_desc') {
    // Appel de la nouvelle fonction pour le tri par note (décroissante)
    $listFeedbacks = $feedbackC->sortFeedbacksByNote(); 
} else {
    // Tri par défaut (par ID/récence, comme défini dans listFeedbacks())
    $listFeedbacks = $feedbackC->listFeedbacks(); 
}

$active_link = 'moderation'; // Pour surligner "Modération du Forum" dans la sidebar

// Fonction pour afficher les étoiles
function displayRatingStars($note) {
    $html = '<div class="rating-stars">';
    $note = max(0, min(5, (int)$note)); 
    for ($i = 0; $i < $note; $i++) {
        $html .= '<i class="fas fa-star filled"></i>';
    }
    for ($i = $note; $i < 5; $i++) {
        $html .= '<i class="far fa-star empty"></i>';
    }
    $html .= '</div>';
    return $html;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Feedbacks - InnovaTech Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../front office/style.css"> 
    <link rel="stylesheet" href="admin-style.css">
    
    <style>
        /* Styles spécifiques pour le tableau de Feedback */
        .data-table-section { overflow-x: auto; }
        .data-table { width: 100%; border-collapse: collapse; font-size: 0.9em; text-align: left; }
        .data-table th, .data-table td { padding: 12px 15px; border-bottom: 1px solid hsla(var(--foreground), 0.1); color: hsl(var(--foreground)); }
        .data-table thead tr { background-color: hsla(var(--background), 0.3); }
        .data-table th { color: hsl(var(--muted-foreground)); font-weight: 500; font-size: 0.85em; }
        .data-table tbody tr:hover { background-color: hsla(var(--primary), 0.05); }

        /* Style pour la colonne Commentaire (tronquée) */
        .comment-cell {
            max-width: 300px; 
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; 
        }

        /* Style des étoiles */
        .rating-stars { font-size: 1.1em; }
        .rating-stars i.filled { color: #f39c12; }
        .rating-stars i.empty { color: #ccc; }

        /* Boutons d'Action */
        .action-btn { margin-right: 0.5rem; text-decoration: none; font-size: 1.1em; transition: color 0.2s; }
        .action-btn.view { color: hsl(var(--primary)); }
        .action-btn.delete { color: hsl(0, 84%, 60%); }
        /* Style pour le bouton Ajouter */
        .action-btn-primary { 
            background: var(--gradient-primary);
            color: hsl(var(--primary-foreground)) !important;
            padding: 0.5rem 1rem;
            border-radius: var(--radius);
            text-decoration: none;
            font-weight: 600;
            box-shadow: var(--shadow-neon);
            transition: var(--transition-smooth);
            display: inline-flex;
            align-items: center;
        }
        .action-btn-primary i { margin-right: 0.5rem; }

        /* Styles pour le tri */
        .sort-link {
            color: inherit;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .sort-link i {
            margin-left: 5px;
            font-size: 0.7em;
            opacity: 0.5; /* Flèche désactivée par défaut */
        }
        .sort-active {
            color: hsl(var(--primary));
            font-weight: 700;
        }
        .sort-active i {
            opacity: 1; /* Flèche activée */
        }
    </style>
</head>
<body class="admin-body">

    <aside class="sidebar glass-card">
        <div class="sidebar-header">
            <a href="#" class="logo glow-text">InnovaTech</a>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="#"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
                <li><a href="#"><i class="fas fa-users"></i> Gestion des Utilisateurs</a></li>
                <li><a href="listJeux.php"><i class="fas fa-gamepad"></i> Gestion des Jeux</a></li>
                <li class="<?= $active_link == 'moderation' ? 'active' : '' ?>"><a href="listFeedbacks.php"><i class="fas fa-comments"></i> Modération du Forum</a></li>
                <li><a href="#"><i class="fas fa-newspaper"></i> Articles & Actualités</a></li>
                <li><a href="#"><i class="fas fa-trophy"></i> Tournois</a></li>
                <li><a href="#"><i class="fas fa-cog"></i> Paramètres</a></li>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <a href="#" class="neon-line"><i class="fas fa-sign-out-alt"></i> Déconnexion</a>
        </div>
    </aside>

    <div class="main-content">
        
        <header class="admin-header">
            <div class="header-title">
                <h1>Modération des Feedbacks</h1>
                <p>Liste et gestion de tous les avis des utilisateurs.</p>
            </div>
            <div class="header-user-profile">
                <span class="glow-text">Admin</span>
                <i class="fas fa-user-shield"></i>
            </div>
        </header>

        <main class="admin-main">
            <section class="data-table-section glass-card">
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 class="glow-text">Feedbacks Enregistrés</h3>
                    <div style="display: flex; gap: 10px;">
                        <a href="listJeux.php" class="action-btn-primary" style="background: none; box-shadow: none; color: hsl(var(--muted-foreground)) !important; padding: 0.5rem 1rem;"><i class="fas fa-gamepad"></i> Retour aux Jeux</a>
                        <a href="Ajouter_Feedback.php" class="action-btn-primary"><i class="fas fa-plus-circle"></i> Ajouter un Feedback</a>
                    </div>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Jeu</th>
                            <th class="<?= $sort_order === 'note_desc' ? 'sort-active' : '' ?>">
                                <a href="?sort=<?= $sort_order === 'note_desc' ? '' : 'note_desc' ?>" class="sort-link">
                                    Note
                                    <?php if ($sort_order === 'note_desc'): ?>
                                        <i class="fas fa-sort-down"></i> <?php else: ?>
                                        <i class="fas fa-sort"></i> <?php endif; ?>
                                </a>
                            </th>
                            <th>Commentaire</th>
                            <th>Utilisateur</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($listFeedbacks && $listFeedbacks->rowCount() > 0): ?>
                            <?php foreach ($listFeedbacks as $feedback): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($feedback['titreJeu'] ?? $feedback['idJeu']) ?> 
                                    <?php if (!isset($feedback['titreJeu'])): ?>
                                        <span style="color: red; font-size: 0.8em;">(Jointure manquante)</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= displayRatingStars($feedback['note']) ?></td>
                                <td class="comment-cell" title="<?= htmlspecialchars($feedback['commentaire']) ?>">
                                    <?= htmlspecialchars($feedback['commentaire']) ?>
                                </td>
                                <td><?= htmlspecialchars($feedback['idUtilisateur']) ?></td>
                                <td>
                                    <a href="Modifer_Feedback.php?id=<?= htmlspecialchars($feedback['idFeedback']) ?>" 
                                       class="action-btn view" 
                                       title="Modifier">
                                         <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <a href="Remove_Feedback.php?id=<?= htmlspecialchars($feedback['idFeedback']) ?>" 
                                       class="action-btn delete" 
                                       title="Supprimer" 
                                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer le feedback #<?= htmlspecialchars($feedback['idFeedback']) ?> ? Cette action est irréversible.');">
                                         <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: hsl(var(--muted-foreground));">Aucun feedback trouvé.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>
</html>