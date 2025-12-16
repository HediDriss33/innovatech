<?php
require_once(__DIR__ . '/../config.php');
include(__DIR__ . '/../Model/QuizModel.php');

class QuizC {

    // Questions methods
    public function listQuestions() {
        try {
            return QuestionModel::getAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function addQuestion($question, $odd) {
        try {
            return QuestionModel::add($question, $odd);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function updateQuestion($id, $question, $odd) {
        try {
            return QuestionModel::update($id, $question, $odd);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function deleteQuestion($id) {
        try {
            return QuestionModel::delete($id);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // Responses methods
    public function listReponses() {
        try {
            return ReponseModel::getAll();
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function addReponse($id_question, $reponse, $vraie) {
        try {
            return ReponseModel::add($id_question, $reponse, $vraie);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function updateReponse($id_reponse, $id_question, $reponse, $vraie) {
        try {
            return ReponseModel::update($id_reponse, $id_question, $reponse, $vraie);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function getQuestions() {
        $sql = "SELECT id_question, question FROM question ORDER BY id_question ASC";
        $db = config::getConnexion();
        try {
            return $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    // ODD methods
    public function listODD() {
        $sql = "SELECT DISTINCT odd FROM question ORDER BY odd ASC";
        $db = config::getConnexion();
        try {
            $list = $db->query($sql);
            return $list->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function addODD($odd) {
        $sql = "INSERT INTO question (question, odd) VALUES ('', :odd)";
        $db = config::getConnexion();
        try {
            $query = $db->prepare($sql);
            $query->execute(['odd' => $odd]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }

    public function deleteODD($odd) {
        $db = config::getConnexion();
        try {
            $db->prepare("DELETE FROM reponse WHERE id_question IN (SELECT id_question FROM question WHERE odd = :o)")->execute(["o" => $odd]);
            $db->prepare("DELETE FROM question WHERE odd = :o")->execute(["o" => $odd]);
        } catch (Exception $e) {
            die('Error: ' . $e->getMessage());
        }
    }
}
?>