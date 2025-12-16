<?php
require_once(__DIR__ . '/../../Controller/FeedbackC.php');
require_once(__DIR__ . '/../../Model/Feedback.php'); 

$feedbackC = new FeedbackC();
$message = '';
$errors = [];
$feedback_id = $_GET['id'] ?? null;
$feedback_data = null;
$active_link = 'moderation'; 

// 1. CHARGEMENT INITIAL DES DONNÉES DU FEEDBACK ET DES JEUX
if ($feedback_id) {
    // Récupérer les données du feedback existant
    $feedback_data = $feedbackC->showFeedback($feedback_id);
    
    // Récupérer la liste des jeux pour le SELECT
    $listJeux = $feedbackC->listAllGames(); 

    if (!$feedback_data) {
        // Redirection si l'ID n'existe pas
        header('Location: listFeedbacks.php');
        exit;
    }
} else {
    // Redirection si pas d'ID
    header('Location: listFeedbacks.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 2. RÉCUPÉRATION ET NETTOYAGE DES DONNÉES POST
    $note = trim($_POST['note'] ?? '');
    $commentaire = trim($_POST['commentaire'] ?? '');
    $idJeu = trim($_POST['idJeu'] ?? '');
    
    // On conserve l'ID Utilisateur existant dans la base de données pour la modification.
    $idUtilisateur = $feedback_data['idUtilisateur'];
    
    // La date est gérée par la BDD ou ignorée, elle n'est plus transmise au constructeur.
    // $dateFeedback = date('Y-m-d'); <-- SUPPRIMÉ

    // 3. VALIDATION CÔTÉ SERVEUR (ID Utilisateur non vérifié car non issu du POST)
    
    // Validation Note (1-5)
    if (!filter_var($note, FILTER_VALIDATE_INT, array("options" => array("min_range" => 1, "max_range" => 5)))) {
        $errors['note'] = "La Note doit être un nombre entier entre 1 et 5.";
    } else {
        $note = (int)$note;
    }

    // Validation Commentaire (Longueur min 5)
    if (empty($commentaire) || strlen($commentaire) < 5) {
        $errors['commentaire'] = "Le Commentaire doit contenir au moins 5 caractères.";
    }

    // Validation ID Jeu (doit être sélectionné et positif)
    if (!filter_var($idJeu, FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)))) {
        $errors['idJeu'] = "Veuillez sélectionner un Jeu valide.";
    } else {
        $idJeu = (int)$idJeu;
    }
    
    // 4. EXÉCUTION DE LA MISE À JOUR
    if (empty($errors)) {
        
        // CORRECTION : Appel du constructeur avec les arguments dans le bon ordre (4 arguments + ID du feedback)
        $updated_feedback = new Feedback(
            $note,
            $commentaire,
            $idJeu,
            $idUtilisateur, // Utilisation de l'ID Utilisateur d'origine
            $feedback_id    // Passage de l'ID pour le constructeur
        );

        // Assurez-vous que votre méthode updateFeedback accepte l'objet et l'ID
        $feedbackC->updateFeedback($updated_feedback, $feedback_id);
        
        header('Location: listFeedbacks.php');
        exit;
    } else {
        $message = "Erreur de validation. Veuillez corriger les champs.";
        // Si erreur, on utilise les données POST pour pré-remplir le formulaire
        $feedback_data = array_merge($feedback_data, $_POST); 
    }
}

// Fonction utilitaire pour récupérer la valeur (POST ou DB)
function get_value($key, $default_data) {
    // Récupère la valeur dans $_POST en cas d'erreur de soumission
    // Sinon, récupère la valeur initiale de la base de données
    return $_POST[$key] ?? ($default_data[$key] ?? '');
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier Feedback #<?= htmlspecialchars($feedback_id) ?> - InnovaTech Admin</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../front office/style.css"> 
    <link rel="stylesheet" href="admin-style.css">
    
    <style>
        /* Styles conservés... */
        .form-section { padding: 2rem; }
        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; color: hsl(var(--foreground)); }
        .form-group input[type="text"], 
        .form-group input[type="number"], 
        .form-group textarea,
        .form-group select {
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
        /* Style pour afficher l'ID Utilisateur en lecture seule si désiré */
        .read-only-field {
            padding: 0.75rem;
            border: 1px dashed hsla(var(--foreground), 0.3);
            border-radius: var(--radius);
            background-color: hsla(var(--foreground), 0.1);
            color: hsl(var(--foreground));
            font-size: 1em;
            display: block;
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
                <h1>Modifier Feedback #<?= htmlspecialchars($feedback_id) ?></h1>
                <p>Mise à jour des détails de l'avis utilisateur.</p>
            </div>
            <div class="header-user-profile">
                <span class="glow-text">Admin</span>
                <i class="fas fa-user-shield"></i>
            </div>
        </header>

        <main class="admin-main">
            <section class="form-section glass-card">
                
                <h2 class="glow-text" style="margin-bottom: 1.5rem;">Modifier le Feedback</h2>
                
                <?php if ($message): ?>
                    <p style="color: <?= empty($errors) ? 'hsl(142, 71%, 45%)' : 'hsl(0, 84%, 60%)' ?>; font-weight: bold; padding: 10px 0;"><?= $message ?></p>
                <?php endif; ?>
                
                <form action="" method="post" onsubmit="return validateForm();">
                    
                    <div class="form-group">
                        <label for="note">Note (1-5):</label>
                        <input type="number" id="note" name="note" min="1" max="5" required value="<?= htmlspecialchars(get_value('note', $feedback_data)) ?>">
                        <span class="error-message"><?= $errors['note'] ?? '' ?></span> 
                        <span id="error-note" class="error-message"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="commentaire">Commentaire (min. 5 caractères):</label>
                        <textarea id="commentaire" name="commentaire" required><?= htmlspecialchars(get_value('commentaire', $feedback_data)) ?></textarea>
                        <span class="error-message"><?= $errors['commentaire'] ?? '' ?></span>
                        <span id="error-commentaire" class="error-message"></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="idJeu">Nom du Jeu:</label>
                        <select id="idJeu" name="idJeu" required>
                            <option value="">-- Sélectionnez un Jeu --</option>
                            <?php 
                            if ($listJeux && is_array($listJeux) || $listJeux instanceof Traversable) :
                                // Récupère la valeur actuelle (POST ou DB)
                                $current_idJeu = get_value('idJeu', $feedback_data);
                                foreach ($listJeux as $jeu): 
                                    $selected = ($current_idJeu == $jeu['idJeu']) ? 'selected' : '';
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
                    
                    <div class="form-group">
                        <label>ID Utilisateur (Créateur d'origine):</label>
                        <span class="read-only-field"><?= htmlspecialchars(get_value('idUtilisateur', $feedback_data)) ?></span>
                        </div>
                    
                    <input type="submit" value="Enregistrer les Modifications" class="submit-btn">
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