<?php
// Utilisation de require_once pour éviter la redéclaration de la classe Jeu si elle est déjà incluse par JeuC.
require_once(__DIR__ . '/../../Controller/JeuC.php');
require_once(__DIR__ . '/../../Model/Jeu.php');

$jeuC = new JeuC();
$message = '';
$currentJeu = null;
$errors = []; // Initialisation pour la validation PHP

if (!isset($_GET['id'])) {
    die("ID du jeu manquant.");
}

$id = (int)$_GET['id'];

// --- Validation et Traitement du formulaire (POST) ---
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Récupération et Nettoyage des données
    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $lienJeu = trim($_POST['lienJeu'] ?? '');
    $categorie = trim($_POST['categorie'] ?? '');
    $niveauImpact = trim($_POST['niveauImpact'] ?? '');
    $idAdmin = trim($_POST['idAdmin'] ?? '');

    // 2. Validation des données (Même logique que addJeu.php)
    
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
        
        // Assurez-vous d'avoir la classe Jeu disponible ici (d'où l'importance de require_once)
        $jeu = new Jeu(
            $id, 
            $titre,
            $description,
            $lienJeu,
            $categorie,
            $niveauImpact,
            $idAdmin
        );

        $jeuC->updateJeu($jeu, $id);
        $message = "Jeu mis à jour avec succès !";
        // Redirection pour éviter la resoumission du formulaire et afficher le nouveau statut
        header("Location: editJeu.php?id=$id&status=success");
        exit;
    } else {
        $message = "Erreur de validation. Veuillez corriger les champs.";
    }
}

// --- Chargement initial des données ou après une erreur ---

// Si le formulaire vient d'être soumis et qu'il y a des erreurs, on utilise les données POST
if (!empty($errors) && $_SERVER["REQUEST_METHOD"] == "POST") {
     $data_to_display = $_POST;
} else {
    // Sinon, on charge les données depuis la base
    $data_db = $jeuC->showJeu($id);
    if ($data_db) {
        $data_to_display = $data_db;
    } else {
        die("Jeu non trouvé.");
    }
}

// Construction de l'objet ou de la structure à afficher
$currentJeu = new Jeu(
    $data_to_display['idJeu'] ?? $id,
    $data_to_display['titre'] ?? '',
    $data_to_display['description'] ?? '',
    $data_to_display['lienJeu'] ?? '',
    $data_to_display['categorie'] ?? '',
    $data_to_display['niveauImpact'] ?? '',
    $data_to_display['idAdmin'] ?? null
);

// Afficher le message de succès après une redirection (si présent)
if (isset($_GET['status']) && $_GET['status'] == 'success') {
    $message = "Jeu mis à jour avec succès !";
}

$active_link = 'jeux'; 
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le Jeu</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../front office/style.css"> 
    <link rel="stylesheet" href="admin-style.css">
    
    <script>
        function validateJeuForm() {
    // CORRECTION : Changer l'ID recherché de 'addJeuForm' à 'editJeuForm'
    const form = document.getElementById('editJeuForm'); 
    if (!form) {
        console.error("Form element 'editJeuForm' not found.");
        return false;
    }

    let isValid = true;

    // Helper function to show/hide error messages
    const displayError = (fieldId, message) => {
        const inputElement = document.getElementById(fieldId);
        let errorElement = document.getElementById(fieldId + 'Error');

        // Note: Dans votre HTML, les tags <span> d'erreur n'ont pas d'ID,
        // donc nous allons les créer dynamiquement ou les mettre à jour s'ils existent déjà.
        if (!errorElement) {
            errorElement = document.createElement('span');
            errorElement.id = fieldId + 'Error';
            errorElement.style.color = 'red';
            errorElement.style.fontSize = '0.9em';
            errorElement.style.display = 'block';
            if (inputElement) {
                // Insère l'élément d'erreur après le champ d'entrée
                inputElement.parentNode.insertBefore(errorElement, inputElement.nextSibling); 
            }
        }
        
        errorElement.textContent = message;
        if (message) {
            isValid = false;
            if (inputElement) {
                // inputElement.style.borderColor = 'red'; // Désactivé pour le design moderne
            }
        } else {
            if (inputElement) {
                // inputElement.style.borderColor = ''; // Désactivé pour le design moderne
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
    <style>
        /* Styles CSS inchangés pour le design */
        .form-section {
            padding: 2rem;
            border-radius: var(--radius-lg);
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
            margin-bottom: 1rem;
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
                <h1>Modifier le Jeu</h1>
                <p>Mise à jour des informations pour le jeu ID: <?= $currentJeu->getIdJeu() ?></p>
            </div>
            <div class="header-user-profile">
                <span class="glow-text">Admin</span>
                <i class="fas fa-user-shield"></i>
            </div>
        </header>

        <main class="admin-main">
            <section class="form-section glass-card">
                
                <h2 class="glow-text">Modification du Jeu</h2>
                <?php if ($message): ?>
                    <p style="color: <?= empty($errors) ? 'hsl(142, 71%, 45%)' : 'hsl(0, 84%, 60%)' ?>; font-weight: bold; padding: 10px 0;"><?= $message ?></p>
                <?php endif; ?>

                <form id="editJeuForm" action="editJeu.php?id=<?= $currentJeu->getIdJeu() ?>" method="post" onsubmit="return validateJeuForm()">
                    
                    <div class="form-group">
                        <label for="titre">Titre (requis):</label>
                        <input type="text" id="titre" name="titre" value="<?= htmlspecialchars($currentJeu->getTitre()) ?>" required>
                        <span id="titreError" style="color: red; font-size: 0.9em;"><?= $errors['titre'] ?? '' ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Description (requise):</label>
                        <textarea id="description" name="description" required><?= htmlspecialchars($currentJeu->getDescription()) ?></textarea>
                        <span id="descriptionError" style="color: red; font-size: 0.9em;"><?= $errors['description'] ?? '' ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="lienJeu">Lien du Jeu:</label>
                        <input type="url" id="lienJeu" name="lienJeu" value="<?= htmlspecialchars($currentJeu->getLienJeu()) ?>">
                        <span id="lienJeuError" style="color: red; font-size: 0.9em;"><?= $errors['lienJeu'] ?? '' ?></span>
                    </div>

                    <div class="form-group">
                        <label for="categorie">Catégorie:</label>
                        <input type="text" id="categorie" name="categorie" value="<?= htmlspecialchars($currentJeu->getCategorie()) ?>">
                        <span id="categorieError" style="color: red; font-size: 0.9em;"><?= $errors['categorie'] ?? '' ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="niveauImpact">Niveau d'Impact:</label>
                        <input type="text" id="niveauImpact" name="niveauImpact" value="<?= htmlspecialchars($currentJeu->getNiveauImpact()) ?>">
                        <span id="niveauImpactError" style="color: red; font-size: 0.9em;"><?= $errors['niveauImpact'] ?? '' ?></span>
                    </div>
                    
                    <div class="form-group">
                        <label for="idAdmin">ID Administrateur:</label>
                        <input type="number" id="idAdmin" name="idAdmin" value="<?= htmlspecialchars($currentJeu->getIdAdmin()) ?>">
                        <span id="idAdminError" style="color: red; font-size: 0.9em;"><?= $errors['idAdmin'] ?? '' ?></span>
                    </div>
                    
                    <input type="submit" value="Sauvegarder les modifications" class="submit-btn">
                </form>
                
                <p style="margin-top: 2rem;">
                    <a href="listJeux.php" style="color: hsl(var(--muted-foreground)); text-decoration: none;"><i class="fas fa-arrow-left"></i> Retour à la liste</a>
                </p>

            </section>
        </main>
    </div>

</body>
</html>