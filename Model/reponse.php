<?php
class ReponseModel {

    public static function add($id_question, $reponse, $vraie) {
        $pdo = config::getConnexion();
        $stmt = $pdo->prepare("\n            INSERT INTO reponse (id_question, reponse, vraie)\n            VALUES (:idq, :rep, :vraie)\n        ");

        return $stmt->execute([
            "idq"   => $id_question,
            "rep"   => $reponse,
            "vraie" => $vraie
        ]);
    }

    public static function update($id_reponse, $id_question, $reponse, $vraie) {
        $pdo = config::getConnexion();

        $stmt = $pdo->prepare("\n            UPDATE reponse\n            SET id_question = :idq,\n                reponse = :rep,\n                vraie = :vraie\n            WHERE id_reponse = :id\n        ");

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
        return $pdo->query("\n            SELECT * FROM reponse\n            ORDER BY id_question ASC, id_reponse ASC\n        ")->fetchAll();
    }
}
