<?php
// On inclut le contrôleur pour accéder à la fonction deleteFeedback
require_once(__DIR__ . '/../../Controller/FeedbackC.php');

$feedbackC = new FeedbackC();

// 1. Récupération de l'ID depuis la requête GET
$idFeedback = $_GET['id'] ?? null;

if ($idFeedback !== null) {
    try {
        // Validation basique de l'ID (doit être un entier positif)
        $id = (int)$idFeedback;

        if ($id > 0) {
            // 2. Appel de la fonction de suppression
            $feedbackC->deleteFeedback($id);
            
            // OPTIONNEL : Vous pourriez ajouter un message de succès en session ici.
        }
        
    } catch (Exception $e) {
        // En cas d'erreur (ex: problème de base de données), vous pouvez logger l'erreur
        // et rediriger l'utilisateur.
        // echo "Erreur lors de la suppression: " . $e->getMessage();
    }
} 
// 3. Redirection vers la page de liste des feedbacks (listFeedbacks.php)
// C'est l'étape cruciale après toute action GET/POST simple
header('Location: listFeedbacks.php');
exit;
?>