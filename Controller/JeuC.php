<?php
require_once(__DIR__ . '/../config.php');
include(__DIR__ . '/../Model/Jeu.php');

class JeuC{

    public function listJeux() {
        $sql = "SELECT * FROM jeu";
        $db = config::getConnexion();
        try {
            $list = $db->query($sql);
            return $list;
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

    public function deleteJeu($id) {
        $sql = "DELETE FROM jeu WHERE idJeu = :idJeu";
        $db = config::getConnexion();
        $req = $db->prepare($sql);
        $req->bindValue(':idJeu', $id, PDO::PARAM_INT);
        try {
            $req->execute();
        } catch (Exception $e) {
            die('Error:' . $e->getMessage());
        }
    }

    public function addJeu(Jeu $jeu) {
        $sql = "INSERT INTO jeu (titre, description, lienJeu, categorie, niveauImpact, idAdmin) 
                VALUES (:titre, :description, :lienJeu, :categorie, :niveauImpact, :idAdmin)";

        $db = config::getConnexion();

        try {
            $query = $db->prepare($sql);
            $query->execute([
                'titre' => $jeu->getTitre(),
                'description' => $jeu->getDescription(),
                'lienJeu' => $jeu->getLienJeu(),
                'categorie' => $jeu->getCategorie(),
                'niveauImpact' => $jeu->getNiveauImpact(),
                'idAdmin' => $jeu->getIdAdmin()
            ]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function updateJeu(Jeu $jeu, $id) {
        try {
            $db = config::getConnexion();
            $query = $db->prepare(
                'UPDATE jeu SET 
                    titre = :titre,
                    description = :description,
                    lienJeu = :lienJeu,
                    categorie = :categorie,
                    niveauImpact = :niveauImpact,
                    idAdmin = :idAdmin
                WHERE idJeu = :idJeu'
            );
            $query->execute([
                'idJeu' => $id,
                'titre' => $jeu->getTitre(),
                'description' => $jeu->getDescription(),
                'lienJeu' => $jeu->getLienJeu(),
                'categorie' => $jeu->getCategorie(),
                'niveauImpact' => $jeu->getNiveauImpact(),
                'idAdmin' => $jeu->getIdAdmin()
            ]);
        } catch (PDOException $e) {
            die('Error: ' . $e->getMessage());
        }
    }


    public function showJeu($id) {
        $sql = "SELECT * FROM jeu WHERE idJeu = :idJeu";
        $db = config::getConnexion();
        $query = $db->prepare($sql);
        $query->bindValue(':idJeu', $id, PDO::PARAM_INT);

        try {
            $query->execute();
            $jeu = $query->fetch();
            return $jeu;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }


    /**
     * Searches for games based on a search term across multiple fields.
     *
     * @param string $searchTerm The term to search for.
     * @return PDOStatement|false Returns the PDOStatement object on success, or false on error.
     */
    public function multiSearchJeu(string $searchTerm) {
        // Use the LIKE operator for partial matching in multiple columns
        $sql = "SELECT * FROM jeu WHERE titre LIKE :search OR description LIKE :search OR categorie LIKE :search";

        $db = config::getConnexion();

        try {
            $query = $db->prepare($sql);
            
            // The search term needs to be wrapped with '%' for the LIKE query
            $searchParam = '%' . $searchTerm . '%';
            
            $query->execute(['search' => $searchParam]);
            
            return $query;
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }




  



}
?>

