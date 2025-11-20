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
            <li><a href="#" class="neon-line">Profil</a></li>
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
                <div class="user-profile">
                    <div class="avatar-circle">
                        <!-- Affiche la 1ère lettre du pseudo ou 'A' par défaut -->
                        <?php echo strtoupper(substr(isset($_SESSION['pseudo']) ? $_SESSION['pseudo'] : 'A', 0, 1)); ?>
                    </div>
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