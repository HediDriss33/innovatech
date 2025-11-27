<?php
session_start();
include '../../Controller/UtilisateurC.php';

// Sécurité 1 : Si pas connecté, direction Login
if (!isset($_SESSION['id'])) {
    header('Location: login.php');
    exit();
}

// Sécurité 2 : Si c'est un ADMIN, il n'a rien à faire ici -> Direction Dashboard
// --- AJOUTER CE BLOC ---
if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    header('Location: ../backoffice/admin.php');
    exit();
}

$userC = new UtilisateurC();
$joueur = $userC->recupererJoueur($_SESSION['id']);

// Avatar par défaut
$avatarPath = !empty($joueur['avatar']) ? "uploads/" . $joueur['avatar'] : "https://via.placeholder.com/150/000000/FFFFFF/?text=User";

// Compatibilité PHP 5.6 pour la bio
$bioText = !empty($joueur['bio']) ? $joueur['bio'] : "Aucune bio renseignée. Prêt à jouer !";
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil - InnovaTech</title>
    <link rel="stylesheet" href="style.css">
    <!-- FontAwesome pour les icônes -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* --- Styles Spécifiques au Profil V2 --- */
        
        /* Bannière d'arrière-plan décorative */
        .profile-banner {
            height: 200px;
            background: linear-gradient(to right, hsl(var(--card)), hsl(var(--primary) / 0.2));
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            position: relative;
            margin-bottom: 4rem; /* Espace pour l'avatar qui dépasse */
            border-bottom: 1px solid hsl(var(--primary) / 0.3);
        }

        /* Conteneur de l'Avatar (chevauche la bannière) */
        .avatar-container {
            position: absolute;
            bottom: -50px;
            left: 50%;
            transform: translateX(-50%);
            width: 160px;
            height: 160px;
            border-radius: 50%;
            padding: 5px; /* Espace pour la bordure néon */
            background: hsl(var(--background)); /* Couleur de fond pour cacher la bannière derrière */
            box-shadow: 0 0 30px hsl(var(--primary) / 0.4);
        }

        .profile-img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid hsl(var(--primary));
        }

        /* En-tête (Pseudo + Niveau) */
        .profile-identity {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .profile-identity h1 {
            font-size: 2.5rem;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .level-badge {
            display: inline-block;
            margin-top: 10px;
            background: hsla(var(--primary), 0.1);
            color: hsl(var(--primary));
            border: 1px solid hsl(var(--primary));
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
            box-shadow: 0 0 10px hsl(var(--primary) / 0.2);
        }

        /* Grille d'informations style "HUD" */
        .hud-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr); /* 2 Colonnes */
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        /* Une case d'information */
        .hud-box {
            background: hsla(var(--secondary), 0.4);
            border: 1px solid hsl(var(--card-border));
            padding: 1rem;
            border-radius: var(--radius);
            position: relative;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .hud-box:hover {
            border-color: hsl(var(--primary));
            box-shadow: 0 0 15px hsla(var(--primary), 0.1);
            transform: translateY(-2px);
        }

        /* Icône dans la case */
        .hud-icon {
            width: 40px;
            height: 40px;
            background: hsla(var(--primary), 0.1);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: hsl(var(--primary));
            font-size: 1.2rem;
        }

        .hud-content {
            display: flex;
            flex-direction: column;
        }

        .hud-label {
            font-size: 0.75rem;
            color: hsl(var(--muted-foreground));
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 2px;
        }

        .hud-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
        }

        /* --- Modifs CSS pour la Bio --- */

        /* Classe utilitaire pour prendre toute la largeur de la grille */
        .span-full {
            grid-column: 1 / -1; 
        }

        /* Ajustement spécifique pour la Bio (car le texte peut être long) */
        .bio-box {
            align-items: flex-start; /* L'icône reste en haut */
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }

        .bio-content {
            line-height: 1.6;
            font-size: 1rem;
            white-space: pre-line; /* Garde les retours à la ligne */
            color: hsl(var(--foreground)); /* Texte clair normal */
        }

        .bio-terminal::before {
            content: "Bio";
            position: absolute;
            top: -10px;
            left: 20px;
            background: hsl(var(--card));
            padding: 0 10px;
            font-size: 0.8rem;
            color: hsl(var(--primary));
            font-weight: bold;
        }

        .bio-text {
            color: #ccc;
            line-height: 1.6;
        }

        /* Responsive : 1 colonne sur mobile */
        @media (max-width: 768px) {
            .hud-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <?php include 'partials/header.php'; ?>

    <main class="container" style="padding-top: 120px; padding-bottom: 50px;">
        
        <!-- Carte Principale -->
        <div class="glass-card glow-border" style="max-width: 900px; margin: 0 auto; padding: 0; overflow: visible;">
            
            <!-- Bannière + Avatar -->
            <div class="profile-banner">
                <div class="avatar-container">
                    <img src="<?php echo htmlspecialchars($avatarPath); ?>" alt="Avatar" class="profile-img">
                </div>
            </div>

            <!-- Contenu sous la bannière -->
            <div style="padding: 0 3rem 3rem 3rem;">
                
                <!-- Pseudo et Niveau -->
                <div class="profile-identity">
                    <h1 class="glow-text"><?php echo htmlspecialchars($joueur['pseudo']); ?></h1>
                    <span class="level-badge">
                        <i class="fas fa-trophy"></i> Niveau <?php echo isset($joueur['niveau']) ? $joueur['niveau'] : '1'; ?>
                    </span>
                </div>

                <!-- Grille d'infos (HUD) -->
                <div class="hud-grid">
                    
                    <!-- Nom -->
                    <div class="hud-box">
                        <div class="hud-icon"><i class="fas fa-user"></i></div>
                        <div class="hud-content">
                            <span class="hud-label">Nom</span>
                            <span class="hud-value"><?php echo htmlspecialchars($joueur['nom']); ?></span>
                        </div>
                    </div>

                    <!-- Prénom -->
                    <div class="hud-box">
                        <div class="hud-icon"><i class="fas fa-user-tag"></i></div>
                        <div class="hud-content">
                            <span class="hud-label">Prénom</span>
                            <span class="hud-value"><?php echo htmlspecialchars($joueur['prenom']); ?></span>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="hud-box">
                        <div class="hud-icon"><i class="fas fa-envelope"></i></div>
                        <div class="hud-content">
                            <span class="hud-label">Email</span>
                            <span class="hud-value"><?php echo htmlspecialchars($joueur['email']); ?></span>
                        </div>
                    </div>

                    <!-- Date d'inscription -->
                    <div class="hud-box">
                        <div class="hud-icon"><i class="fas fa-calendar-alt"></i></div>
                        <div class="hud-content">
                            <span class="hud-label">Membre depuis</span>
                            <span class="hud-value"><?php echo htmlspecialchars($joueur['date_inscription']); ?></span>
                        </div>
                    </div>

                    <!-- Bio (Style harmonisé HUD) -->
                    <div class="hud-box span-full bio-box">
                        <!-- Icône alignée en haut -->
                        <div class="hud-icon" style="margin-top: 5px;">
                            <i class="fas fa-align-left"></i>
                        </div>
                        
                        <div class="hud-content" style="width: 100%;">
                            <span class="hud-label">Biographie</span>
                            <!-- Affichage du texte avec le style standard -->
                            <div class="bio-content">
                                <?php echo nl2br(htmlspecialchars($bioText)); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Bouton Modifier -->
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="edit_profile.php" class="cta-button hover-glow" style="padding: 1rem 3rem;">
                        <i class="fas fa-edit"></i> Modifier le profil
                    </a>
                </div>

            </div>
        </div>
    </main>

</body>
</html>