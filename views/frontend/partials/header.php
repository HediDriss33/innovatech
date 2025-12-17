<?php
// On vérifie si la session est démarrée, sinon on la démarre
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

<<<<<<< HEAD
// On suppose que $BASE_URL_ROOT est défini dans index.php et est globalement disponible.
// Si ce n'est pas le cas, vous devez le définir ici
// J'utilise une variable locale $ROOT pour la lisibilité
$URL = "/innova_tech/index.php";

// FORCE le chemin vers l'index de la RACINE du projet
// Cela évite de rester bloqué dans /views/frontend/
$ROOT_INDEX = "/innova_tech/index.php"; 
>>>>>>> e1e44d3 (Integration Forum)
?>

<header class="glass-card glow-border">
    <nav class="container">
<<<<<<< HEAD
    <link rel="stylesheet" href="/innova_tech/views/frontend/style.css">
<link rel="stylesheet" href="/innova_tech/views/frontend/assets/css/style.css">

    <link rel="stylesheet" href="/innova_tech/views/frontend/assets/css/style.css">
        <a href="<?= $ROOT_INDEX ?>?entity=utilisateur&action=home" class="logo glow-text">InnovaTech</a>

        <link rel="stylesheet" href="/innova_tech/views/frontend/style.css">
        <link rel="stylesheet" href="/innova_tech/views/frontend/assets/css/style.css">

        <a href="<?= $ROOT_INDEX ?>?entity=user&action=index" class="logo glow-text">InnovaTech</a>
>>>>>>> e1e44d3 (Integration Forum)
        
        <ul>
            <li><a href="<?= $ROOT_INDEX ?>?entity=user&action=index" class="neon-line">Accueil</a></li>
            
            <li>
<<<<<<< HEAD
            <li>
    <a href="/innova_tech/index.php?entity=event&action=list" 
       style="font-weight: bold; color: #00ff9d; text-decoration: none; border-bottom: 2px solid #00ff9d;">
        Real Life Event
    </a>
</li>

                <a href="<?= $ROOT_INDEX ?>?entity=event&action=list" 
                   style="font-weight: bold; color: #00ff9d; text-decoration: none; border-bottom: 2px solid #00ff9d;">
                    Real Life Event
                </a>
>>>>>>> e1e44d3 (Integration Forum)
            </li>
            
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
                <li><a href="<?= $ROOT_INDEX ?>?entity=user&action=profile" class="neon-line">Profil</a></li>
            <?php endif; ?>
            
<<<<<<< HEAD
            <li><a href="#" class="neon-line">Forum</a></li>

            <li><a href="<?= $ROOT_INDEX ?>?entity=forum&action=index" class="neon-line">Forum</a></li>
>>>>>>> e1e44d3 (Integration Forum)
        </ul>

        <div class="auth-buttons" style="display: flex; align-items: center; gap: 15px;">
            
            <?php if (isset($_SESSION['id'])): ?>
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <a href="<?= $ROOT_INDEX ?>?entity=dashboard" class="cta-button hover-glow"
                    style="background: var(--destructive); color: #FFD700; border:none; font-weight:bold; background-color:black;">
                    <i class="fas fa-cog"></i> Administration
                    </a>
                <?php endif; ?>

                <a href="<?= $ROOT_INDEX ?>?entity=user&action=profile" class="user-profile-link" style="text-decoration: none; color: inherit;">
<<<<<<< HEAD
    <div class="user-profile" style="cursor: pointer;">
        <?php 
            $hasAvatar = isset($_SESSION['avatar']) && !empty($_SESSION['avatar']);
        ?>
        <?php if ($hasAvatar): ?>
        <div class="header-avatar-img-container" 
            style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: 2px solid #00ff9d; display:flex; justify-content:center; align-items:center;">
            
            <img src="uploads/<?php echo htmlspecialchars($_SESSION['avatar']); ?>" 
                alt="Avatar" 
                style="width: 100%; height: 100%; object-fit: cover;">
                
        </div>
        <?php else: ?>
            <div class="avatar-circle">
                <?php echo strtoupper(substr(isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : 'A', 0, 1)); ?>
            </div>
        <?php endif; ?>
            <span class="user-pseudo glow-text">
                <?php echo htmlspecialchars(isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : 'Utilisateur'); ?>
            </span>
    </div>
</a>
                    
                    <a href="<?= $ROOT_INDEX ?>?entity=user&action=logout" class="cta-button-outline hover-glow">Logout</a>

                    <div class="user-profile" style="cursor: pointer;">
                        <?php 
                            $hasAvatar = isset($_SESSION['avatar']) && !empty($_SESSION['avatar']);
                        ?>
                        <?php if ($hasAvatar): ?>
                        <div class="header-avatar-img-container" 
                            style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: 2px solid #00ff9d; display:flex; justify-content:center; align-items:center;">
                            
                            <img src="/innova_tech/uploads/<?php echo htmlspecialchars($_SESSION['avatar']); ?>" 
                                alt="Avatar" 
                                style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <?php else: ?>
                            <div class="avatar-circle">
                                <?php echo strtoupper(substr(isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : 'A', 0, 1)); ?>
                            </div>
                        <?php endif; ?>
                        <span class="user-pseudo glow-text">
                            <?php echo htmlspecialchars(isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : 'Utilisateur'); ?>
                        </span>
                    </div>
                </a>
                
                <a href="<?= $ROOT_INDEX ?>?entity=user&action=logout" class="cta-button-outline hover-glow">Logout</a>
>>>>>>> e1e44d3 (Integration Forum)

            <?php else: ?>
                <a href="<?= $ROOT_INDEX ?>?entity=user&action=login" class="cta-button-outline hover-glow">Login</a>
                <a href="<?= $ROOT_INDEX ?>?entity=user&action=register" class="cta-button hover-glow">Rejoignez-nous</a>
            <?php endif; ?>

        </div>
    </nav>
</header>