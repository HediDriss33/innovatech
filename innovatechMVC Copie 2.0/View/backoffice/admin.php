<?php
session_start();
include '../../Controller/UtilisateurC.php';

// Sécurité
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../frontoffice/login.php');
    exit();
}

$userC = new UtilisateurC();

// --- LOGIQUE DE RECHERCHE ---
if (isset($_GET['search']) && !empty($_GET['search'])) {
    // Si une recherche est faite
    $listeJoueurs = $userC->rechercherJoueurs($_GET['filter'], $_GET['search']);
} else {
    // Sinon, affichage normal
    $listeJoueurs = $userC->afficherJoueurs();
}

$nombreJoueurs = $userC->countJoueurs();
$nombreBannis = $userC->countBannedUsers();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="../frontoffice/style.css">
    <link rel="stylesheet" href="admin-style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* --- Styles CSS pour la Recherche --- */
        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 15px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            background: rgba(255, 255, 255, 0.05);
            padding: 5px;
            border-radius: var(--radius);
            border: 1px solid hsl(var(--card-border));
        }

        .search-select, .search-input {
            background: transparent;
            border: none;
            color: white;
            padding: 8px 12px;
            outline: none;
            font-family: inherit;
        }

        .search-select {
            border-right: 1px solid hsl(var(--card-border));
            color: hsl(var(--primary));
            cursor: pointer;
        }
        
        .search-select option {
            background-color: hsl(var(--card));
            color: white;
        }

        .search-btn {
            background: hsl(var(--primary));
            color: hsl(var(--primary-foreground));
            border: none;
            padding: 0 15px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .search-btn:hover {
            box-shadow: 0 0 10px hsl(var(--primary) / 0.5);
        }

        .reset-btn {
            display: flex;
            align-items: center;
            color: hsl(var(--destructive));
            text-decoration: none;
            padding: 0 10px;
            font-size: 1.2rem;
        }

        .stats-container { display: flex; justify-content: center; gap: 20px; margin-bottom: 2rem; }
        .big-stat-card { text-align: center; padding: 1.5rem 3rem; border: 1px solid hsl(var(--primary)); border-radius: 1.5rem; }
        .big-stat-card h2 { font-size: 2.5rem; margin: 0; color: hsl(var(--primary)); }
        .big-stat-card p { font-size: 1rem; color: white; margin-top: 5px; }
        html { scroll-behavior: smooth; }
        
        /* Petit badge pour le statut */
        .status-badge {
            font-size: 0.8rem;
            padding: 3px 8px;
            border-radius: 12px;
            font-weight: bold;
        }
        .status-active { background: rgba(0, 255, 157, 0.1); color: #00ff9d; border: 1px solid #00ff9d; }
        .status-banned { background: rgba(255, 68, 68, 0.1); color: #ff4444; border: 1px solid #ff4444; }
    </style>
</head>
<body class="admin-body">

    <!-- Sidebar -->
    <aside class="sidebar glass-card">
        <div class="sidebar-header">
            <a href="#" class="logo glow-text">InnovaTech</a>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="#liste-joueurs"><i class="fas fa-users"></i> Joueurs</a></li>
            </ul>
        </nav>
        <div class="sidebar-footer">
            <a href="../frontoffice/index.php" class="neon-line" style="color: hsl(var(--primary)); margin-bottom:15px;">
                <i class="fas fa-globe"></i> Voir la plateforme
            </a>
            <a href="../frontoffice/logout.php" class="neon-line" style="color: var(--destructive);">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </aside>

    <div class="main-content">
        <header class="admin-header glass-card">
            <div class="header-title">
                <h1>Tableau de bord</h1>
            </div>
            <div class="header-user-profile">
                <span class="glow-text" style="color:#FFD700;">ADMIN</span>
                <i class="fas fa-user-shield"></i>
            </div>
        </header>

        <main class="admin-main">
            
            <div class="stats-container">
                <div class="glass-card big-stat-card hover-glow">
                    <i class="fas fa-users" style="color:white; font-size: 2rem;"></i>
                    <h2 class="glow-text"><?php echo $nombreJoueurs; ?></h2>
                    <p>Joueurs Total</p>
                </div>
                <div class="glass-card big-stat-card hover-glow" style="border-color: #ff4444;">
                    <i class="fas fa-ban" style="color:#ff4444; font-size: 2rem;"></i>
                    <h2 class="glow-text" style="color:#ff4444; text-shadow: 0 0 10px #ff4444;"><?php echo $nombreBannis; ?></h2>
                    <p style="color:#ff4444;">Comptes Bannis</p>
                </div>
            </div>

            <section id="liste-joueurs" class="data-table-section glass-card">
                
                <div class="table-header">
                    <h3 class="glow-text" style="margin:0;">Liste des Joueurs</h3>
                    
                    <form method="GET" action="#liste-joueurs" class="search-form">
                        <select name="filter" class="search-select">
                            <option value="pseudo" <?php if(isset($_GET['filter']) && $_GET['filter'] == 'pseudo') echo 'selected'; ?>>Pseudo</option>
                            <option value="email" <?php if(isset($_GET['filter']) && $_GET['filter'] == 'email') echo 'selected'; ?>>Email</option>
                            <option value="niveau" <?php if(isset($_GET['filter']) && $_GET['filter'] == 'niveau') echo 'selected'; ?>>Niveau</option>
                        </select>

                        <input type="text" name="search" class="search-input" placeholder="Rechercher..." 
                               value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">

                        <button type="submit" class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>

                        <?php if(isset($_GET['search']) && !empty($_GET['search'])): ?>
                            <a href="admin.php#liste-joueurs" class="reset-btn" title="Effacer la recherche">
                                <i class="fas fa-times"></i>
                            </a>
                        <?php endif; ?>
                    </form>
                </div>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Pseudo</th>
                            <th>Email</th>
                            <th>Niveau</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="result-area"> <!-- Ajout de l'ID pour le JS de recherche -->
                    
                    <!-- CORRECTION DE L'ERREUR PHP ICI -->
                    <?php if (count($listeJoueurs) > 0): ?>
                        
                        <?php foreach ($listeJoueurs as $joueur): ?>
                        <tr>
                            <td style="font-weight:bold; color:hsl(var(--primary));">
                                <?php echo htmlspecialchars($joueur['pseudo']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($joueur['email']); ?></td>
                            <td><?php echo $joueur['niveau']; ?></td>
                            
                            <!-- J'ai ajouté cette colonne pour correspondre au header "Statut" -->
                            <td>
                                <?php if (isset($joueur['is_banned']) && $joueur['is_banned'] == 1): ?>
                                    <span class="status-badge status-banned">BANNI</span>
                                <?php else: ?>
                                    <span class="status-badge status-active">ACTIF</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <!-- Modifier -->
                                <a href="update_user.php?id=<?php echo $joueur['id_utilisateur']; ?>" class="action-btn view" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <!-- Ban / Unban -->
                                <?php if (isset($joueur['is_banned']) && $joueur['is_banned'] == 1): ?>
                                    <a href="ban_user.php?id=<?php echo $joueur['id_utilisateur']; ?>&etat=0" 
                                    class="action-btn" 
                                    style="color: #00ff9d; margin-right: 5px;" 
                                    title="Débannir">
                                        <i class="fas fa-unlock"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="ban_user.php?id=<?php echo $joueur['id_utilisateur']; ?>&etat=1" 
                                    class="action-btn" 
                                    style="color: #ff4444; margin-right: 5px;" 
                                    title="Bannir"
                                    onclick="return confirm('Êtes-vous sûr de vouloir bannir cet utilisateur ?');">
                                        <i class="fas fa-ban"></i>
                                    </a>
                                <?php endif; ?>

                                <!-- Supprimer -->
                                <a href="delete_user.php?id=<?php echo $joueur['id_utilisateur']; ?>" class="action-btn delete" onclick="return confirm('Supprimer définitivement ?');" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>

                    <?php else: ?>
                        <!-- LE ELSE EST MAINTENANT CORRECTEMENT PLACÉ -->
                        <tr>
                            <td colspan="5" style="text-align:center; padding: 2rem; color: hsl(var(--muted-foreground));">
                                Aucun joueur trouvé.
                            </td>
                        </tr>
                    <?php endif; ?>
                    
                    </tbody>
                </table>
            </section>

        </main>
    </div>
    
    <!-- Script pour la recherche AJAX -->
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const searchInput = document.querySelector('input[name="search"]');
            const filterSelect = document.querySelector('select[name="filter"]');
            const resultArea = document.getElementById('result-area');

            // On vérifie si les éléments existent avant d'ajouter les écouteurs
            if(searchInput && resultArea) {
                
                function performSearch() {
                    const searchValue = searchInput.value;
                    const filterValue = filterSelect.value;

                    const formData = new FormData();
                    formData.append('search', searchValue);
                    formData.append('filter', filterValue);

                    fetch('search_users.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.text())
                    .then(html => {
                        resultArea.innerHTML = html;
                    })
                    .catch(error => console.error('Erreur:', error));
                }

                // Recherche à chaque frappe
                searchInput.addEventListener('keyup', performSearch);
                // Recherche au changement de filtre
                filterSelect.addEventListener('change', performSearch);
            }
        });
    </script>
</body>
</html>