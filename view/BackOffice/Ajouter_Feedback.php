<?php
// Utilisation de require_once est la bonne pratique pour les classes
require_once(__DIR__ . '/../../Controller/FeedbackC.php');
require_once(__DIR__ . '/../../Model/Feedback.php'); 

$feedbackC = new FeedbackC();
$listJeux = $feedbackC->listAllGames(); // Récupère tous les Jeux (ID et Titre)

$message = '';
$errors = [];
// Définition du lien actif pour la sidebar
$active_link = 'moderation'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Récupération et Nettoyage des données
    $note = trim($_POST['note'] ?? '');
    $commentaire = trim($_POST['commentaire'] ?? '');
    // $idJeu est récupéré du <select>
    $idJeu = trim($_POST['idJeu'] ?? '');
    
    // ATTENTION: L'ID Utilisateur doit être récupéré ici (ex: session)
    // REMPLACER 1 PAR LA RÉCUPÉRATION DE L'ID DE L'ADMIN CONNECTÉ
    $idUtilisateur = 1; 

    // La date est retirée de la gestion PHP, elle sera gérée par la BDD (ex: NOW())
    // $dateFeedback = date('Y-m-d'); <-- Supprimé

    // 2. Validation des données (CÔTÉ SERVEUR)
    
    // Validation Note (1-5)
    if (!filter_var($note, FILTER_VALIDATE_INT, array("options" => array("min_range" => 1, "max_range" => 5)))) {
        $errors['note'] = "La Note est requise et doit être un nombre entier entre 1 et 5.";
    } else {
        $note = (int)$note;
    }

    // Validation Commentaire (Longueur min 5)
    if (empty($commentaire) || strlen($commentaire) < 5) {
        $errors['commentaire'] = "Le Commentaire est requis et doit contenir au moins 5 caractères.";
    }

    // Validation ID Jeu (doit être sélectionné et positif)
    if (!filter_var($idJeu, FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)))) {
        $errors['idJeu'] = "Veuillez sélectionner un Jeu valide.";
    } else {
        $idJeu = (int)$idJeu;
    }
    
    // 3. Exécution si aucune erreur n'est présente
    if (empty($errors)) {
        
        // CORRECTION : Appel du constructeur avec 4 arguments uniquement (note, commentaire, idJeu, idUtilisateur)
        $feedback = new Feedback(
            $note,
            $commentaire,
            $idJeu,
            $idUtilisateur 
        );

        $feedbackC->addFeedback($feedback);
        
        // Redirection après succès (Post/Redirect/Get)
        header('Location: listFeedbacks.php');
        exit;
    } else {
        $message = "Erreur de validation. Veuillez corriger les champs.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Feedback - InnovaTech Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../front office/style.css"> 
    <link rel="stylesheet" href="admin-style.css">
    
    <style>
        /* Styles pour assurer la cohérence et la lisibilité du formulaire */
        .form-section { padding: 2rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: hsl(var(--foreground)); }
        .form-group input[type="text"], 
        .form-group input[type="number"], 
        .form-group textarea,
        .form-group select { /* Style pour SELECT ajouté */
            width: 100%;
            padding: 0.75rem;
            border: 1px solid hsla(var(--foreground), 0.2);
            border-radius: var(--radius);
            background-color: hsla(var(--background), 0.5); 
            color: hsl(var(--foreground));
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }
        .form-group textarea {
            min-height: 150px;
            resize: vertical;
        }
        .submit-btn {
            background: var(--gradient-primary);
            color: hsl(var(--primary-foreground)) !important;
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: var(--radius);
            font-weight: 600;
            cursor: pointer;
            box-shadow: var(--shadow-neon);
            transition: var(--transition-smooth);
            width: 100%; 
            margin-top: 1rem;
        }
        .submit-btn:hover {
            opacity: 0.9;
            box-shadow: 0 0 15px hsla(var(--primary), 0.5);
        }
        .error-message {
            color: hsl(0, 84%, 60%); 
            font-size: 0.9em;
            display: block;
            margin-top: 5px;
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
                <h1>Ajouter un Feedback</h1>
                <p>Formulaire d'enregistrement manuel d'un avis.</p>
            </div>
            <div class="header-user-profile">
                <span class="glow-text">Admin</span>
                <i class="fas fa-user-shield"></i>
            </div>
        </header>

        <main class="admin-main">
            <section class="form-section glass-card">
                
                <h2 class="glow-text" style="margin-bottom: 1.5rem;">Détails du Feedback</h2>
                
                <?php if ($message): ?>
                    <p style="color: <?= empty($errors) ? 'hsl(142, 71%, 45%)' : 'hsl(0, 84%, 60%)' ?>; font-weight: bold; padding: 10px 0;"><?= $message ?></p>
                <?php endif; ?>
                
                <form action="" method="post" onsubmit="return validateForm();">
                    
                    <div class="form-group">
                        <label for="note">Note (1-5):</label>
                        <input type="number" id="note" name="note" min="1" max="5" required value="<?= htmlspecialchars($_POST['note'] ?? '') ?>">
                        <span class="error-message"><?= $errors['note'] ?? '' ?></span> 
                        <span id="error-note" class="error-message"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="commentaire">Commentaire (min. 5 caractères):</label>
                        <textarea id="commentaire" name="commentaire" required><?= htmlspecialchars($_POST['commentaire'] ?? '') ?></textarea>
                        <span class="error-message"><?= $errors['commentaire'] ?? '' ?></span>
                        <span id="error-commentaire" class="error-message"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="idJeu">Nom du Jeu:</label>
                        <select id="idJeu" name="idJeu" required>
                            <option value="">-- Sélectionnez un Jeu --</option>
                            <?php 
                            if ($listJeux && is_array($listJeux) || $listJeux instanceof Traversable) :
                                foreach ($listJeux as $jeu): 
                                    // Garde la sélection après une erreur PHP
                                    $selected = (isset($_POST['idJeu']) && $_POST['idJeu'] == $jeu['idJeu']) ? 'selected' : '';
                            ?>
                                <option value="<?= htmlspecialchars($jeu['idJeu']) ?>" <?= $selected ?>>
                                    <?= htmlspecialchars($jeu['titre']) ?>
                                </option>
                            <?php 
                                endforeach;
                            endif;
                            ?>
                        </select>
                        <span class="error-message"><?= $errors['idJeu'] ?? '' ?></span>
                        <span id="error-idJeu" class="error-message"></span>
                    </div>
                    
                    <input type="submit" value="Enregistrer le Feedback" class="submit-btn">
                </form>
                
                <p style="margin-top: 2rem;">
                    <a href="listFeedbacks.php" style="color: hsl(var(--muted-foreground)); text-decoration: none;"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
                </p>

            </section>
        </main>
    </div>

    <script>
        function validateForm() {
            let isValid = true;
            
            function setError(id, message) {
                const element = document.getElementById(id);
                if (element) {
                    element.textContent = message;
                }
                if (message) {
                    isValid = false;
                }
            }

            // --- 1. Validation de la Note ---
            const note = document.getElementById('note').value;
            if (note === "" || isNaN(note) || parseInt(note) < 1 || parseInt(note) > 5) {
                setError('error-note', "Veuillez entrer une note valide entre 1 et 5.");
            } else {
                setError('error-note', "");
            }

            // --- 2. Validation du Commentaire ---
            const commentaire = document.getElementById('commentaire').value.trim();
            if (commentaire.length < 5) {
                setError('error-commentaire', "Le commentaire doit contenir au moins 5 caractères.");
            } else {
                setError('error-commentaire', "");
            }

            // --- 3. Validation de l'ID Jeu (SELECT) ---
            const idJeu = document.getElementById('idJeu').value;
            if (idJeu === "" || isNaN(idJeu) || parseInt(idJeu) < 1) { 
                setError('error-idJeu', "Veuillez sélectionner un jeu.");
            } else {
                setError('error-idJeu', "");
            }

            return isValid;
        }
    </script>

</body>
</html>