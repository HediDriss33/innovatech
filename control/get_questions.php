<?php
require_once "../view/config.php";

if (!isset($_GET['odd'])) {
    echo "<p>Erreur : odd manquant.</p>";
    exit;
}

$odd = intval($_GET["odd"]);
$pdo = config::getConnexion();

$stmt = $pdo->prepare("SELECT * FROM question WHERE odd = :odd ORDER BY id_question ASC");
$stmt->execute(["odd" => $odd]);

$questions = $stmt->fetchAll();

+
foreach ($questions as $q) {
    echo "<p><strong>{$q['id_question']}. {$q['question']}</strong></p>";
}
?>
