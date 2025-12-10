<?php
require_once __DIR__ . "/../view/config.php";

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
