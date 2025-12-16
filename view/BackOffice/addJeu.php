<?php
// Utilisation de require_once pour éviter la redéclaration de classe.
require_once(__DIR__ . '/../../Controller/JeuC.php');


$message = '';
$jeuC = new JeuC();
$errors = []; // Tableau pour stocker les erreurs de validation
$active_link = 'jeux'; // Pour surligner "Gestion des Jeux" dans la sidebar

// --- Traitement du formulaire ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Récupération et Nettoyage des données
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $lienJeu = trim($_POST['lienJeu'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $niveauImpact = trim($_POST['niveauImpact'] ?? '');
    $idAdmin = trim($_POST['idAdmin'] ?? '');

    // 2. Validation des données (Votre logique de validation existante)
    
    if (empty($titre) || strlen($titre) < 3 || strlen($titre) > 100) {
        $errors['titre'] = "Le Titre est requis et doit contenir entre 3 et 100 caractères.";
    }

    if (empty($description) || strlen($description) < 10) {
        $errors['description'] = "La Description est requise et doit contenir au moins 10 caractères.";
    }

    if (!empty($lienJeu)) {
        if (!filter_var($lienJeu, FILTER_VALIDATE_URL)) {
            $errors['lienJeu'] = "Le Lien du Jeu n'est pas une URL valide.";
        } else {
            $lienJeu = filter_var($lienJeu, FILTER_SANITIZE_URL);
        }
    } else {
        $lienJeu = null;
    }
    
    if (!empty($categorie) && strlen($categorie) > 50) {
        $errors['categorie'] = "La Catégorie ne doit pas dépasser 50 caractères.";
    }

    if (!empty($niveauImpact) && strlen($niveauImpact) > 50) {
        $errors['niveauImpact'] = "Le Niveau d'Impact ne doit pas dépasser 50 caractères.";
    }

    if (!empty($idAdmin)) {
        if (!filter_var($idAdmin, FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)))) {
            $errors['idAdmin'] = "L'ID Administrateur doit être un nombre entier positif.";
        } else {
            $idAdmin = (int)$idAdmin;
        }
    } else {
        $idAdmin = null;
    }

    // 3. Exécution si aucune erreur n'est présente
    if (empty($errors)) {
        
        $jeu = new Jeu(
            null, // L'ID sera auto-incrémenté
            $titre,
            $description,
            $lienJeu,
            $categorie,
            $niveauImpact,
            $idAdmin 
        );

        $jeuC->addJeu($jeu);
        
        // Redirection après succès
        header('Location: listJeux.php');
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
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un Jeu - InnovaTech Admin</title>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../front office/style.css"> 
    <link rel="stylesheet" href="admin-style.css">
    
    <style>
        /* Styles spécifiques pour le formulaire d'ajout */
        .form-section {
            padding: 2rem;
            border-radius: var(--radius-lg);
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: hsl(var(--foreground));
            font-weight: 600;
        }
        .form-section input[type="text"], 
        .form-section input[type="url"],
        .form-section input[type="number"],
        .form-section textarea {
            width: 100%;
            padding: 0.75rem;
            border-radius: var(--radius);
            border: 1px solid hsl(var(--card-border));
            background-color: hsla(var(--background), 0.7);
            color: hsl(var(--foreground));
            transition: border-color 0.3s;
        }
        .form-section input:focus,
        .form-section textarea:focus {
            border-color: hsl(var(--primary));
            outline: none;
        }
        .form-section textarea {
            min-height: 150px;
            resize: vertical;
        }
        .submit-btn {
            background: var(--gradient-primary);
            color: hsl(var(--primary-foreground));
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            transition: opacity 0.3s;
            box-shadow: var(--shadow-neon);
            font-weight: 600;
        }
        .submit-btn:hover {
            opacity: 0.9;
        }
        .error-message {
            color: red; 
            font-size: 0.9em; 
            margin-top: 0.25rem;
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
                <h1>Ajouter un Nouveau Jeu</h1>
                <p>Formulaire d'enregistrement pour un nouveau jeu vidéo ou interactif.</p>
            </div>
            <div class="header-user-profile">
                <span class="glow-text">Admin</span>
                <i class="fas fa-user-shield"></i>
            </div>
        </header>

        <main class="admin-main">
            <section class="form-section glass-card">
                
                <h2 class="glow-text" style="margin-bottom: 1.5rem;">Détails du Jeu</h2>
                
                <?php if ($message): ?>
                    <p style="color: <?= empty($errors) ? 'hsl(142, 71%, 45%)' : 'hsl(0, 84%, 60%)' ?>; font-weight: bold; padding: 10px 0;"><?= $message ?></p>
                <?php endif; ?>
                
                <form id="addJeuForm" action="" method="post" onsubmit="return validateJeuForm()">
                    
                    <div class="form-group">
                        <label for="titre">Titre (requis):</label>
                        <input type="text" id="titre" name="titre" required value="<?= htmlspecialchars($_POST['titre'] ?? '') ?>">
                        <span id="titreError" class="error-message"><?= $errors['titre'] ?? '' ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description (requise):</label>
                        <textarea id="description" name="description" required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        <span id="descriptionError" class="error-message"><?= $errors['description'] ?? '' ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="lienJeu">Lien du Jeu:</label>
                        <input type="url" id="lienJeu" name="lienJeu" value="<?= htmlspecialchars($_POST['lienJeu'] ?? '') ?>">
                        <span id="lienJeuError" class="error-message"><?= $errors['lienJeu'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="categorie">Catégorie:</label>
                        <input type="text" id="categorie" name="categorie" value="<?= htmlspecialchars($_POST['categorie'] ?? '') ?>">
                        <span id="categorieError" class="error-message"><?= $errors['categorie'] ?? '' ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="niveauImpact">Niveau d'Impact:</label>
                        <input type="text" id="niveauImpact" name="niveauImpact" value="<?= htmlspecialchars($_POST['niveauImpact'] ?? '') ?>">
                        <span id="niveauImpactError" class="error-message"><?= $errors['niveauImpact'] ?? '' ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="idAdmin">ID Administrateur:</label>
                        <input type="number" id="idAdmin" name="idAdmin" value="<?= htmlspecialchars($_POST['idAdmin'] ?? '') ?>">
                        <span id="idAdminError" class="error-message"><?= $errors['idAdmin'] ?? '' ?></span>
                    </div>
                    
                    <input type="submit" value="Enregistrer le Jeu" class="submit-btn">
                </form>
                
                <p style="margin-top: 2rem;">
                    <a href="listJeux.php" style="color: hsl(var(--muted-foreground)); text-decoration: none;"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
                </p>

            </section>
        </main>
    </div>
    
    <script>
        // Function de controle de saisie : 
        function validateJeuForm() {
            const form = document.getElementById('addJeuForm');
            // La vérification de l'ID du formulaire est maintenant correcte dans les deux fichiers
            if (!form) {
                console.error("Form element 'addJeuForm' not found.");
                return false;
            }

            let isValid = true;

            // Helper function to show/hide error messages
            const displayError = (fieldId, message) => {
                const inputElement = document.getElementById(fieldId);
                // Utilisation des tags <span> avec ID existants dans le HTML pour l'affichage des erreurs PHP
                const errorElement = document.getElementById(fieldId + 'Error'); 

                if (!errorElement) {
                    // Ne devrait pas se produire si le HTML est correctement structuré
                    return; 
                }
                
                errorElement.textContent = message;
                if (message) {
                    isValid = false;
                    if (inputElement) {
                        // Mettre en évidence visuellement le champ en erreur
                        inputElement.style.borderColor = 'hsl(0, 84%, 60%)'; 
                    }
                } else {
                    if (inputElement) {
                        inputElement.style.borderColor = 'hsl(var(--card-border))'; // Reset border
                    }
                }
            };

            // --- 1. Validation du Titre ---
            const titre = document.getElementById('titre').value.trim();
            if (titre.length < 3 || titre.length > 100) {
                displayError('titre', "Le Titre doit contenir entre 3 et 100 caractères.");
            } else {
                displayError('titre', "");
            }

            // --- 2. Validation de la Description ---
            const description = document.getElementById('description').value.trim();
            if (description.length < 10) {
                displayError('description', "La Description doit contenir au moins 10 caractères.");
            } else {
                displayError('description', "");
            }

            // --- 3. Validation du Lien du Jeu (URL) ---
            const lienJeu = document.getElementById('lienJeu').value.trim();
            if (lienJeu) {
                try {
                    new URL(lienJeu);
                    displayError('lienJeu', "");
                } catch (e) {
                    displayError('lienJeu', "Le Lien du Jeu n'est pas une URL valide.");
                }
            } else {
                displayError('lienJeu', "");
            }

            // --- 4. Validation de la Catégorie ---
            const categorie = document.getElementById('categorie').value.trim();
            if (categorie.length > 50) {
                displayError('categorie', "La Catégorie ne doit pas dépasser 50 caractères.");
            } else {
                displayError('categorie', "");
            }

            // --- 5. Validation du Niveau d'Impact ---
            const niveauImpact = document.getElementById('niveauImpact').value.trim();
            if (niveauImpact.length > 50) {
                displayError('niveauImpact', "Le Niveau d'Impact ne doit pas dépasser 50 caractères.");
            } else {
                displayError('niveauImpact', "");
            }

            // --- 6. Validation de l'ID Administrateur ---
            const idAdmin = document.getElementById('idAdmin').value.trim();
            if (idAdmin) {
                const adminIdInt = parseInt(idAdmin, 10);
                if (isNaN(adminIdInt) || adminIdInt <= 0 || idAdmin.indexOf('.') !== -1) {
                    displayError('idAdmin', "L'ID Administrateur doit être un nombre entier positif.");
                } else {
                    displayError('idAdmin', "");
                }
            } else {
                displayError('idAdmin', "");
            }

            return isValid;
        }

    </script>
</body>
</html>