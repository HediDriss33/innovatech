<?php
require_once __DIR__ . "/../view/config.php";
require_once __DIR__ . "/../model/questions.php";

class QuestionModel {

    public static function add($question, $odd) {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("INSERT INTO question(question, odd) VALUES (:q, :odd)");
        return $stmt->execute(["q" => $question, "odd" => $odd]);
    }

    public static function update($id, $question, $odd) {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("
            UPDATE question
            SET question = :q, odd = :odd
            WHERE id_question = :id
        ");
        return $stmt->execute(["q" => $question, "odd" => $odd, "id" => $id]);
    }

    public static function delete($id) {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("DELETE FROM question WHERE id_question = :id");
        return $stmt->execute(["id" => $id]);
    }

    public static function getAll() {
        $pdo = config::getConnexion();
        $stmt = $pdo->query("SELECT * FROM question ORDER BY odd, id_question");
        return $stmt->fetchAll();
    }
}
?>
