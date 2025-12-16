<?php
// Inclure les contrôleurs nécessaires
require_once(__DIR__ . '/../../Controller/FeedbackC.php'); 
// NOTE: Assurez-vous que FeedbackC.php contient la fonction listAllGames() et addFeedback().

$feedbackC = new FeedbackC();

// Récupérer la liste des jeux pour le champ de sélection
$listGames = $feedbackC->listAllGames(); 
$games = $listGames->fetchAll(PDO::FETCH_ASSOC); // Récupérer les résultats sous forme de tableau associatif

$message_status = '';

// Traitement du formulaire lorsque l'utilisateur le soumet (méthode POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification simple des données
    if (
        isset($_POST['idJeu']) && 
        isset($_POST['note']) && 
        !empty($_POST['commentaire']) &&
        is_numeric($_POST['idJeu']) && 
        is_numeric($_POST['note'])
    ) {
        // Supposons un utilisateur par défaut pour l'exemple
        // En production, l'ID utilisateur doit venir de la session
        $idUtilisateur = 1; // ID Utilisateur en dur pour l'exemple

        // Créer un nouvel objet Feedback (assurez-vous que la classe Feedback existe)
        // L'ordre des arguments a été corrigé pour correspondre à la signature :
        // (note, commentaire, idJeu, idUtilisateur, idFeedback)
        $newFeedback = new Feedback(
            (int)$_POST['note'],         // Argument 1: note (int)
            $_POST['commentaire'],      // Argument 2: commentaire (string)
            (int)$_POST['idJeu'],        // Argument 3: idJeu (int)
            $idUtilisateur,             // Argument 4: idUtilisateur (int)
            null                        // Argument 5: idFeedback (null pour une nouvelle insertion)
        );

        // Appel de la méthode d'ajout
        try {
            $feedbackC->addFeedback($newFeedback);
            $message_status = '<div class="alert success"><i class="fas fa-check-circle"></i> Merci! Votre feedback a été ajouté avec succès.</div>';
        } catch (Exception $e) {
            // Afficher l'erreur
            $message_status = '<div class="alert error"><i class="fas fa-exclamation-triangle"></i> Erreur lors de l\'ajout: ' . $e->getMessage() . '</div>';
        }
    } else {
        $message_status = '<div class="alert error"><i class="fas fa-exclamation-circle"></i> Veuillez remplir tous les champs (Note et Commentaire).</div>';
    }
}

// Définir la classe active pour la navigation si nécessaire (ici on est sur une page séparée)
$active_link = 'feedback'; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Donner un Feedback - InnovaTech</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        /* Styles spécifiques au formulaire de feedback */
        .feedback-form-container {
            max-width: 600px;
            margin: 50px auto;
            padding: 30px;
            text-align: center;
        }

        .feedback-form-container h1 {
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: hsl(var(--primary));
        }

        .form-group select, 
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid hsla(var(--foreground), 0.2);
            border-radius: var(--radius);
            background-color: hsla(var(--background), 0.7);
            color: hsl(var(--foreground));
            box-sizing: border-box;
            resize: vertical;
        }

        .rating-input {
            display: flex;
            justify-content: center;
            gap: 15px;
            padding: 10px;
        }

        .rating-input input[type="radio"] {
            display: none;
        }

        .rating-input label {
            cursor: pointer;
            font-size: 2em;
            color: #ccc; /* Couleur étoile vide */
            transition: color 0.2s;
        }

        .rating-input input[type="radio"]:checked ~ label,
        .rating-input label:hover,
        .rating-input label:hover ~ label {
            color: #f39c12; /* Couleur étoile remplie */
        }
        
        /* Message de statut */
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: var(--radius);
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert.success {
            background-color: hsla(142, 70%, 50%, 0.15);
            color: hsl(142, 70%, 50%);
        }
        .alert.error {
            background-color: hsla(0, 84%, 60%, 0.15);
            color: hsl(0, 84%, 60%);
        }
    </style>
</head>
<body>

    <header class="glass-card glow-border">
        <nav class="container">
            <a href="#" class="logo glow-text">InnovaTech</a>
            <ul>
                <li><a href="#" class="neon-line">Accueil</a></li>
                <li><a href="#" class="neon-line">Profil</a></li>
                <li><a href="jeux.php" class="neon-line">Jeux</a></li>
                <li><a href="#" class="neon-line">Forum</a></li>
                <li><a href="#" class="neon-line">ODD</a></li>
            </ul>
            <a href="#" class="cta-button hover-glow">Rejoignez-nous</a>
        </nav>
    </header>

    <main class="container">
        <section class="feedback-form-container glass-card hover-glow">
            <h1 class="glow-text">Votre Avis Compte</h1>
            <p>Donnez votre note et laissez un commentaire pour aider la communauté InnovaTech.</p>

            <?= $message_status ?>
            
            <form action="" method="POST">
                
                <div class="form-group">
                    <label for="idJeu"><i class="fas fa-gamepad"></i> Jeu Concerné :</label>
                    <select id="idJeu" name="idJeu" required>
                        <option value="">-- Sélectionnez un jeu --</option>
                        <?php foreach ($games as $game): ?>
                            <option value="<?= htmlspecialchars($game['idJeu']) ?>">
                                <?= htmlspecialchars($game['titre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-star"></i> Votre Note :</label>
                    <div class="rating-input">
                        <input type="radio" id="star5" name="note" value="5" required><label for="star5" title="Excellent (5/5)">★</label>
                        <input type="radio" id="star4" name="note" value="4"><label for="star4" title="Très Bien (4/5)">★</label>
                        <input type="radio" id="star3" name="note" value="3"><label for="star3" title="Bon (3/5)">★</label>
                        <input type="radio" id="star2" name="note" value="2"><label for="star2" title="Moyen (2/5)">★</label>
                        <input type="radio" id="star1" name="note" value="1"><label for="star1" title="Mauvais (1/5)">★</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="commentaire"><i class="fas fa-comment"></i> Commentaire :</label>
                    <textarea id="commentaire" name="commentaire" rows="5" maxlength="500" placeholder="Partagez votre expérience et vos suggestions (max 500 caractères)..." required></textarea>
                </div>

                <button type="submit" class="cta-button-large hover-glow" style="width: 100%;">
                    <i class="fas fa-paper-plane"></i> Soumettre le Feedback
                </button>
            </form>

        </section>
    </main>

    <footer class="glass-card" style="margin-top: 50px;">
        <div class="container">
            <p>&copy; 2025 InnovaTech. Tous droits réservés.</p>
            <div class="social-links">
                <a href="#">Twitter</a>
                <a href="#">Discord</a>
                <a href="#">Twitch</a>
            </div>
        </div>
    </footer>

</body>
</html>