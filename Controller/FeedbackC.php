<?php
require_once(__DIR__ . '/../config.php');
include(__DIR__ . '/../Model/Feedback.php');

class FeedbackC {


// Integration des deux tables SQL - 
    public function listAllGames() {
        $sql = "SELECT idJeu, titre FROM jeu ORDER BY titre ASC"; // Supposons que votre table s'appelle 'jeu' et que le titre est 'titre'
        $db = config::getConnexion();
        try {
            $list = $db->query($sql);
            return $list;
        } catch (Exception $e) {
            // Gérer l'erreur ou retourner un tableau vide
            return []; 
        }
    }



 public function listFeedbacks() {
    // Requête SQL mise à jour avec une jointure (JOIN) pour récupérer le titre du jeu
    $sql = "SELECT 
                F.*, 
                J.titre AS titreJeu
            FROM 
                feedback F
            INNER JOIN 
                Jeu J ON F.idJeu = J.idJeu
            ORDER BY 
                F.idFeedback DESC"; // Ajout d'un ORDER BY pour un tri logique
                
    $db = config::getConnexion();
    try {
        $list = $db->query($sql);
        return $list;
    } catch (Exception $e) {
        die('Error:' . $e->getMessage());
    }
}


    public function deleteFeedback($id) {
        $sql = "DELETE FROM feedback WHERE idFeedback = :idFeedback";
        $db = config::getConnexion();
        $req = $db->prepare($sql);
        $req->bindValue(':idFeedback', $id, PDO::PARAM_INT);
        try {
            $req->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

public function addFeedback(Feedback $feedback) {
        $sql = "INSERT INTO feedback (note, commentaire, idJeu, idUtilisateur)
                VALUES (:note, :commentaire, :idJeu, :idUtilisateur)";
        $db = config::getConnexion();

        try {
            $query = $db->prepare($sql);
            $query->execute([
                'note' => $feedback->getNote(),
                'commentaire' => $feedback->getCommentaire(),
                'idJeu' => $feedback->getIdJeu(),
                'idUtilisateur' => $feedback->getIdUtilisateur()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }





   public function updateFeedback(Feedback $feedback, $id) {
        $sql = "UPDATE feedback SET 
                        note = :note,
                        commentaire = :commentaire,
                        idJeu = :idJeu,
                        idUtilisateur = :idUtilisateur
                WHERE idFeedback = :idFeedback";
        $db = config::getConnexion();

        try {
            $query = $db->prepare($sql);
            $query->execute([
                'note' => $feedback->getNote(),
                'commentaire' => $feedback->getCommentaire(),
                'idJeu' => $feedback->getIdJeu(),
                'idUtilisateur' => $feedback->getIdUtilisateur(),
                'idFeedback' => $id
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }


public function showFeedback($id) {
        $sql = "SELECT * FROM feedback WHERE idFeedback = :idFeedback";
        $db = config::getConnexion();
        $query = $db->prepare($sql);
        $query->bindValue(':idFeedback', $id, PDO::PARAM_INT);

        try {
            $query->execute();
            $feedback = $query->fetch();
            return $feedback;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

/**
     * Trie les feedbacks par note dans l'ordre décroissant (meilleures notes en premier).
     *
     * @return PDOStatement|false Renvoie le PDOStatement sur succès.
     */
    public function sortFeedbacksByNote() {
        // Utilise la même jointure pour inclure le titre du jeu, mais change l'ORDER BY
        $sql = "SELECT 
                    F.*, 
                    J.titre AS titreJeu
                FROM 
                    feedback F
                INNER JOIN 
                    Jeu J ON F.idJeu = J.idJeu
                ORDER BY 
                    F.note DESC, F.idFeedback DESC"; // Tri par note décroissante, puis par ID (pour les ex aequo)
                    
        $db = config::getConnexion();
        try {
            $list = $db->query($sql);
            return $list;
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

}


?>