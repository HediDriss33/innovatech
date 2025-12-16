<?php
require_once(__DIR__ . '/../config.php');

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

class ReponseModel {

    public static function add($id_question, $reponse, $vraie) {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("
            INSERT INTO reponse (id_question, reponse, vraie)
            VALUES (:idq, :rep, :vraie)
        ");

        return $stmt->execute([
            "idq"   => $id_question,
            "rep"   => $reponse,
            "vraie" => $vraie
        ]);
    }

    public static function update($id_reponse, $id_question, $reponse, $vraie) {
        $pdo = config::getConnexion();

        $stmt = $pdo->prepare("
            UPDATE reponse
            SET id_question = :idq,
                reponse = :rep,
                vraie = :vraie
            WHERE id_reponse = :id
        ");

        return $stmt->execute([
            "id"    => $id_reponse,
            "idq"   => $id_question,
            "rep"   => $reponse,
            "vraie" => $vraie
        ]);
    }

    public static function delete($id) {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("DELETE FROM reponse WHERE id_reponse = :id");
        return $stmt->execute(["id" => $id]);
    }

    public static function getAll() {
        $pdo = config::getConnexion();
        return $pdo->query("
            SELECT * FROM reponse
            ORDER BY id_question ASC, id_reponse ASC
        ")->fetchAll();
    }
}
?>