<?php
session_start();
include '../../Controller/UtilisateurC.php';

// Sécurité
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../frontoffice/login.php');
    exit();
}

$userC = new UtilisateurC();
$listeJoueurs = $userC->afficherJoueurs();
$nombreJoueurs = $userC->countJoueurs();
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
        /* Style MODIFIÉ pour la carte (Plus petite) */
        .stats-container {
            display: flex;
            justify-content: center;
            margin-bottom: 2rem;
        }
        .big-stat-card {
            text-align: center;
            padding: 1.5rem 3rem; /* Réduit (avant: 3rem 5rem) */
            border: 1px solid hsl(var(--primary)); /* Bordure plus fine */
            box-shadow: 0 0 15px hsl(var(--primary) / 0.15);
            border-radius: var(--radius-lg);
        }
        .big-stat-card i {
            font-size: 2rem !important; /* Icône plus petite */
            margin-bottom: 0.5rem !important;
        }
        .big-stat-card h2 {
            font-size: 2.5rem; /* Texte plus petit (avant: 4rem) */
            margin: 0;
            color: hsl(var(--primary));
        }
        .big-stat-card p {
            font-size: 1rem; /* Texte plus petit */
            color: white;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }
        
        /* Effet de défilement fluide */
        html {
            scroll-behavior: smooth;
        }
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
                
                <!-- NOUVEAU BOUTON QUI SCROLLE VERS LE TABLEAU -->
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
            
            <!-- Carte réduite -->
            <div class="stats-container">
                <div class="glass-card big-stat-card hover-glow">
                    <i class="fas fa-users" style="color:white;"></i>
                    <h2 class="glow-text"><?php echo $nombreJoueurs; ?></h2>
                    <p>Joueurs</p>
                </div>
            </div>

            <!-- AJOUT DE L'ID POUR LE SCROLL -->
            <section id="liste-joueurs" class="data-table-section glass-card">
                <h3 class="glow-text" style="margin-bottom: 1.5rem;">Liste des Joueurs</h3>
                
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Pseudo</th>
                            <th>Email</th>
                            <th>Niveau</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($listeJoueurs as $joueur): ?>
                        <tr>
                            <td style="font-weight:bold; color:hsl(var(--primary));">
                                <?php echo htmlspecialchars($joueur['pseudo']); ?>
                            </td>
                            <td><?php echo htmlspecialchars($joueur['email']); ?></td>
                            <td><?php echo $joueur['niveau']; ?></td>
                            <td>
                                <a href="update_user.php?id=<?php echo $joueur['id_utilisateur']; ?>" class="action-btn view"><i class="fas fa-edit"></i></a>
                                <a href="delete_user.php?id=<?php echo $joueur['id_utilisateur']; ?>" class="action-btn delete" onclick="return confirm('Supprimer ?');"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

        </main>
    </div>
</body>
</html>