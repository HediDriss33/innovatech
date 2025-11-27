<?php
// On vérifie si la session est démarrée, sinon on la démarre
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<header class="glass-card glow-border">
    <nav class="container">
        <!-- Le logo mène toujours à l'accueil -->
        <a href="index.php" class="logo glow-text">InnovaTech</a>
        <ul>
            <li><a href="index.php" class="neon-line">Accueil</a></li>
            <!-- MODIFICATION ICI : On affiche "Profil" SEULEMENT si c'est un utilisateur classique -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'user'): ?>
                <li><a href="profile.php" class="neon-line">Profil</a></li>
            <?php endif; ?>
            <li><a href="#" class="neon-line">Forum</a></li>
        </ul>

        <div class="auth-buttons" style="display: flex; align-items: center; gap: 15px;">
            
            <?php if (isset($_SESSION['id'])): ?>
                <!-- L'utilisateur est connecté -->

                <!-- 1. BOUTON ADMINISTRATION (Visible seulement pour l'Admin) -->
                <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                    <!-- Le chemin .. remonte d'un dossier pour aller dans backoffice -->
                    <a href="../backoffice/admin.php" class="cta-button hover-glow"
                    style="background: var(--destructive); color: #FFD700; border:none; font-weight:bold; background-color:black;">
                    <i class="fas fa-cog"></i> Administration
                    </a>
                <?php endif; ?>

                <!-- 2. Info Utilisateur (Avatar + Pseudo) -->
                <!-- Dans View/frontoffice/partials/header.php -->
                <div class="user-profile">
                    <!-- CONDITION D'AFFICHAGE -->
                    <?php 
                        // Vérifie si on a un avatar et s'il n'est pas "default.png" (optionnel) ou vide
                        $hasAvatar = isset($_SESSION['avatar']) && !empty($_SESSION['avatar']);
                    ?>
                    <?php if ($hasAvatar): ?>
                    <!-- CAS 1 : Afficher l'IMAGE (Avec style forcé pour éviter le bug d'affichage) -->
                    <div class="header-avatar-img-container" 
                        style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden; border: 2px solid #00ff9d; display:flex; justify-content:center; align-items:center;">
                        
                        <img src="uploads/<?php echo htmlspecialchars($_SESSION['avatar']); ?>" 
                            alt="Avatar" 
                            style="width: 100%; height: 100%; object-fit: cover;">
                            
                    </div>
                <?php else: ?>
                    <!-- CAS 2 : Afficher la LETTRE (Fallback) -->
                    <div class="avatar-circle">
                        <?php echo strtoupper(substr(isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : 'A', 0, 1)); ?>
                    </div>
                <?php endif; ?>
                    <span class="user-pseudo glow-text">
                        <?php echo htmlspecialchars(isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : 'Utilisateur'); ?>
                    </span>
                </div>
                
                <!-- 3. Bouton Logout FrontOffice -->
                <a href="logout.php" class="cta-button-outline hover-glow">Logout</a>

            <?php else: ?>
                <!-- L'utilisateur n'est pas connecté -->
                <a href="login.php" class="cta-button-outline hover-glow">Login</a>
                <a href="register.php" class="cta-button hover-glow">Rejoignez-nous</a>
            <?php endif; ?>

        </div>
    </nav>
</header>