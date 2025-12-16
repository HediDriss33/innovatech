<?php
require_once(__DIR__ . '/../../Controller/JeuC.php');

$jeuC = new JeuC();
$listJeux = null;

$searchTerm = '';

// Check if a search term is present in the URL
if (isset($_GET['search_term']) && !empty($_GET['search_term'])) {
    $searchTerm = htmlspecialchars($_GET['search_term']);
    $listJeux = $jeuC->multiSearchJeu($searchTerm); // Use the multiSearchJeu method
} else {
    // If no search term, display the full list
    $listJeux = $jeuC->listJeux();
}

$active_link = 'jeux';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnovaTech - Gestion des Jeux</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../front office/style.css"> 
    <link rel="stylesheet" href="admin-style.css">
    
    <style>
        /* Styles pour le tableau et les actions (conservés/mis à jour) */

        /* Styles de recherche */
        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 2rem;
            align-items: center;
        }

        .search-input {
            flex-grow: 1;
            padding: 10px 15px;
            border-radius: var(--radius);
            border: 1px solid hsla(var(--foreground), 0.2);
            background-color: hsla(var(--background), 0.5);
            color: hsl(var(--foreground));
            transition: all 0.2s;
            max-width: 400px;
        }

        .search-input:focus {
            border-color: hsl(var(--primary));
            box-shadow: 0 0 5px hsla(var(--primary), 0.5);
            outline: none;
        }

        .search-btn {
            background: var(--gradient-primary);
            color: hsl(var(--primary-foreground));
            padding: 10px 15px;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            font-weight: 600;
            transition: opacity 0.2s;
        }

        .search-btn:hover {
            opacity: 0.9;
        }
        /* Fin des styles de recherche */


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
            gap: 0.5rem;
        }

        .action-btn-primary:hover {
            opacity: 0.9;
            box-shadow: 0 0 15px hsla(var(--primary), 0.5);
        }

        .data-table-section {
            overflow-x: auto;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9em;
            text-align: left;
        }

        .data-table th, .data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid hsla(var(--foreground), 0.1);
            color: hsl(var(--foreground));
            min-width: 80px; 
        }

        .data-table thead tr {
            background-color: hsla(var(--background), 0.3);
            color: hsl(var(--primary-foreground));
            text-transform: uppercase;
            font-weight: 700;
        }
        .data-table th {
            color: hsl(var(--muted-foreground));
            font-weight: 500;
            font-size: 0.85em;
        }

        .data-table tbody tr:hover {
            background-color: hsla(var(--primary), 0.05);
        }
        
        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Style pour les colonnes spécifiques */
        .description-cell {
            max-width: 250px; 
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis; 
        }
        .lien-cell a {
            color: hsl(var(--primary));
            text-decoration: underline;
            font-size: 0.85em;
        }
        /* Fin des styles de tableau */

        .badge {
            display: inline-block;
            padding: 0.3em 0.7em;
            border-radius: var(--radius-sm);
            font-size: 0.8em;
            font-weight: 600;
            text-align: center;
        }
        .badge.user {
            background: hsla(var(--primary), 0.2);
            color: hsl(var(--primary));
        }

        .action-btn {
            margin-right: 0.5rem;
            text-decoration: none;
            font-size: 1.1em;
            transition: color 0.2s;
        }
        .action-btn.view {
            color: hsl(var(--primary));
        }
        .action-btn.delete {
            color: hsl(0, 84%, 60%);
        }
        .action-btn:hover {
            opacity: 0.7;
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
                <li class="<?= $active_link == 'dashboard' ? 'active' : '' ?>"><a href="#"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
                <li><a href="#"><i class="fas fa-users"></i> Gestion des Utilisateurs</a></li>
                <li class="<?= $active_link == 'jeux' ? 'active' : '' ?>"><a href="listJeux.php"><i class="fas fa-gamepad"></i> Gestion des Jeux</a></li>
                <li><a href="#"><i class="fas fa-comments"></i> Modération du Forum</a></li>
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
                <h1>Gestion des Jeux</h1>
                <p>Liste complète des jeux disponibles sur la plateforme</p>
            </div>
            <div class="header-user-profile">
                <span class="glow-text">Admin</span>
                <i class="fas fa-user-shield"></i>
            </div>
        </header>

        <main class="admin-main">
            <section class="data-table-section glass-card">
                
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3 class="glow-text">Jeux Enregistrés</h3>
                    <div style="display: flex; gap: 10px;">
                        <a href="listFeedbacks.php" class="action-btn-primary"><i class="fas fa-comment-dots"></i> FeedBacks</a>
                        <a href="addJeu.php" class="action-btn-primary"><i class="fas fa-plus-circle"></i> Ajouter un Jeu</a>
                    </div>
                </div>

                <form method="GET" action="listJeux.php" class="search-form">
                    <input type="text" name="search_term" class="search-input" placeholder="Rechercher par titre, description ou catégorie..." value="<?= htmlspecialchars($searchTerm) ?>">
                    <button type="submit" class="search-btn"><i class="fas fa-search"></i> Rechercher</button>
                    <?php if (!empty($searchTerm)): ?>
                        <a href="listJeux.php" class="action-btn-primary" style="background: none; box-shadow: none; color: hsl(var(--muted-foreground)) !important;"><i class="fas fa-times"></i> Effacer</a>
                    <?php endif; ?>
                </form>
                
                <?php if (!empty($searchTerm)): ?>
                    <p style="margin-bottom: 1rem; font-style: italic;">Résultats de la recherche pour : "<?= htmlspecialchars($searchTerm) ?>"</p>
                <?php endif; ?>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>ID</th> 
                            <th>Titre</th>
                            <th>Catégorie</th>
                            <th>Description</th> <th>Lien du Jeu</th> <th>Impact</th>
                            <th>Admin ID</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($listJeux && $listJeux->rowCount() > 0): ?>
                            <?php foreach ($listJeux as $jeu): 
                                $lienAffiche = !empty($jeu['lienJeu']) ? parse_url($jeu['lienJeu'], PHP_URL_HOST) : 'N/A';
                            ?>
                            <tr>
                                <td><?= htmlspecialchars($jeu['idJeu']) ?></td>
                                <td><?= htmlspecialchars($jeu['titre']) ?></td>
                                <td><span class="badge user"><?= htmlspecialchars($jeu['categorie']) ?></span></td>
                                <td class="description-cell" title="<?= htmlspecialchars($jeu['description']) ?>">
                                    <?= htmlspecialchars($jeu['description']) ?>
                                </td>
                                <td class="lien-cell">
                                    <?php if (!empty($jeu['lienJeu'])): ?>
                                        <a href="<?= htmlspecialchars($jeu['lienJeu']) ?>" target="_blank" title="<?= htmlspecialchars($jeu['lienJeu']) ?>">
                                            <?= htmlspecialchars($lienAffiche) ?>
                                        </a>
                                    <?php else: ?>
                                        N/A
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($jeu['niveauImpact']) ?></td>
                                <td><?= htmlspecialchars($jeu['idAdmin']) ?? 'N/A' ?></td>
                                <td>
                                    <a href="editJeu.php?id=<?= $jeu['idJeu'] ?>" class="action-btn view" title="Modifier"><i class="fas fa-edit"></i></a>
                                    <a href="deleteJeu.php?id=<?= $jeu['idJeu'] ?>" class="action-btn delete" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce jeu ?');"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; color: hsl(var(--muted-foreground));">
                                    <?php if (!empty($searchTerm)): ?>
                                        Aucun jeu trouvé pour la recherche "<?= htmlspecialchars($searchTerm) ?>".
                                    <?php else: ?>
                                        Aucun jeu trouvé.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </section>
        </main>
    </div>

</body>
</html>