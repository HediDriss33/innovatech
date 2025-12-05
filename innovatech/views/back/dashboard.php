<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - InnovaTech</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/admin-style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="admin-body">

    <aside class="sidebar glass-card">
        <div class="sidebar-header">
            <a href="#" class="logo glow-text">InnovaTech</a>
        </div>
        <nav class="sidebar-nav">
            <ul>
                <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
                <li><a href="index.php?action=home"><i class="fas fa-home"></i> Retour Site</a></li>
            </ul>
        </nav>
    </aside>

    <div class="main-content">
        <header class="admin-header glass-card">
            <div class="header-title">
                <h1>Tableau de bord</h1>
                <p>Gestion du Forum et Signalements</p>
            </div>
            <div class="header-user-profile">
                <span class="glow-text"><?= htmlspecialchars($_SESSION['pseudo'] ?? 'Admin'); ?></span>
            </div>
        </header>

        <main class="admin-main">
            
            <section class="data-table-section glass-card" style="margin-bottom: 2rem;">
                <h3 class="glow-text">Tous les Posts</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Titre</th>
                            <th>Auteur</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($posts as $post): ?>
                        <tr>
                            <td><?= htmlspecialchars($post['title']); ?></td>
                            <td><?= htmlspecialchars($post['pseudo']); ?></td>
                            <td><?= date('d/m/Y', strtotime($post['created_at'])); ?></td>
                            <td>
                                <a href="index.php?action=adminDeletePost&id=<?= $post['id']; ?>" class="action-btn delete" onclick="return confirm('Supprimer ce post ?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <a href="index.php?action=detail&id=<?= $post['id']; ?>" target="_blank" class="action-btn view">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </section>

            <section class="data-table-section glass-card">
                <h3 class="glow-text" style="color:orange;">Signalements en cours</h3>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Raison</th>
                            <th>Signalé par</th>
                            <th>Post concerné</th>
                            <th>Actions</th> </tr>
                    </thead>
                    <tbody>
                        <?php foreach($reports as $report): ?>
                        <tr>
                            <td style="color: #ef4444; font-weight: bold;"><?= htmlspecialchars($report['reason']); ?></td>
                            <td><?= htmlspecialchars($report['reporter']); ?></td>
                            <td><?= htmlspecialchars($report['post_title']); ?></td>
                            <td>
                                <a href="index.php?action=detail&id=<?= $report['post_id']; ?>" target="_blank" class="action-btn view">
                                    <i class="fas fa-eye"></i>
                                </a>
                                
                                <a href="index.php?action=adminResolveReport&id=<?= $report['id']; ?>" class="action-btn delete" 
                                   onclick="return confirm('Supprimer ce signalement ?')">
                                    <i class="fas fa-check-circle" style="color: green;"></i>
                                </a>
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