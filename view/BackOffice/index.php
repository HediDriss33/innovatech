<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InnovaTech - Administration</title>

    <!-- ICONS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- ✅ CSS CORRECT POUR LE DASHBOARD ADMIN -->
    <link rel="stylesheet" href="admin2.css">
</head>

<body class="admin-body">

    <aside class="sidebar glass-card">
        <div class="sidebar-header">
            <a href="#" class="logo glow-text">InnovaTech</a>
        </div>

        <nav class="sidebar-nav">
            <ul>
                <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Tableau de bord</a></li>
                <li><a href="quiz_admin.php"><i class="fas fa-question-circle"></i> Gérer le Quiz</a></li>
                <li><a href="#"><i class="fas fa-users"></i> Gestion des Utilisateurs</a></li>
                <li><a href="listJeux.php"><i class="fas fa-gamepad"></i> Gestion des Jeux</a></li>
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
                <h1>Tableau de bord</h1>
                <p>Aperçu général de l'activité du site</p>
            </div>
            <div class="header-user-profile">
                <span class="glow-text">Admin</span>
                <i class="fas fa-user-shield"></i>
            </div>
        </header>

        <main class="admin-main">

            <section class="stat-cards">
                <div class="stat-card glass-card hover-glow">
                    <div class="stat-content">
                        <div class="stat-icon-wrapper"><i class="fas fa-users"></i></div>
                        <div class="stat-info-wrapper">
                            <p>Utilisateurs Inscrits</p>
                            <h2 class="glow-text">1,254</h2>
                        </div>
                    </div>
                </div>

                <div class="stat-card glass-card hover-glow">
                    <div class="stat-content">
                        <div class="stat-icon-wrapper"><i class="fas fa-gamepad"></i></div>
                        <div class="stat-info-wrapper">
                            <p>Tournois Actifs</p>
                            <h2 class="glow-text">16</h2>
                        </div>
                    </div>
                </div>

                <div class="stat-card glass-card hover-glow">
                    <div class="stat-content">
                        <div class="stat-icon-wrapper"><i class="fas fa-comments"></i></div>
                        <div class="stat-info-wrapper">
                            <p>Nouveaux Messages</p>
                            <h2 class="glow-text">389</h2>
                        </div>
                    </div>
                </div>
            </section>

            <section class="data-table-section glass-card">
                <h3 class="glow-text">Derniers Utilisateurs Inscrits</h3>

                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nom d'utilisateur</th>
                            <th>Email</th>
                            <th>Date d'inscription</th>
                            <th>Rôle</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>ShadowGamer_92</td>
                            <td>s.gamer@email.com</td>
                            <td>12/11/2025</td>
                            <td><span class="badge user">Utilisateur</span></td>
                            <td>
                                <a href="#" class="action-btn view"><i class="fas fa-eye"></i></a>
                                <a href="#" class="action-btn delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <tr>
                            <td>CyberNinja</td>
                            <td>ninja.c@email.com</td>
                            <td>11/11/2025</td>
                            <td><span class="badge user">Utilisateur</span></td>
                            <td>
                                <a href="#" class="action-btn view"><i class="fas fa-eye"></i></a>
                                <a href="#" class="action-btn delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <tr>
                            <td>AdminCore</td>
                            <td>admin@innovatech.com</td>
                            <td>01/10/2025</td>
                            <td><span class="badge admin">Admin</span></td>
                            <td>
                                <a href="#" class="action-btn view"><i class="fas fa-eye"></i></a>
                                <a href="#" class="action-btn delete"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </section>

        </main>
    </div>

</body>
</html>
