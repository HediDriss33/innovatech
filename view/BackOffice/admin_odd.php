<?php
require_once __DIR__ . "/../../config.php";
$pdo = config::getConnexion();

if (isset($_POST["add_odd"])) {
    $num = intval($_POST["odd_number"]);
    $q = $pdo->prepare("INSERT INTO question (question, odd) VALUES ('', :o)");
    $q->execute(["o" => $num]);
}

if (isset($_GET["delete"])) {
    $odd = intval($_GET["delete"]);

    $pdo->prepare("DELETE FROM reponse WHERE id_question IN 
                   (SELECT id_question FROM question WHERE odd = :o)")
        ->execute(["o" => $odd]);

    $pdo->prepare("DELETE FROM question WHERE odd = :o")
        ->execute(["o" => $odd]);
}

$odds = $pdo->query("SELECT DISTINCT odd FROM question ORDER BY odd ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion ODD</title>
    <link rel="stylesheet" href="style_dark.css">
</head>

<body>

<header class="header">
    <div class="nav-container">
        <a class="logo">INNOVATECH</a>
        <nav>
            <a href="../index.html" class="neon-line">Accueil</a>
            <a href="admin_odd.php" class="neon-line">Admin ODD</a>
        </nav>
    </div>
</header>

<div class="question-card" style="margin-top:160px;">
    <h2>🧩 Gestion des ODD</h2>

    <form method="POST" style="margin-bottom:2rem;">
        <h3 style="margin-bottom:10px;">Ajouter un nouvel ODD</h3>
        <input type="number" name="odd_number" placeholder="Numéro ODD" required
               style="padding:.7rem; width:200px; border-radius:10px;">
        <button class="next-btn" name="add_odd">Ajouter</button>
    </form>

    <h3>Liste des ODD existants :</h3>

    <?php foreach ($odds as $o): ?>
        <div class="answer-option" style="cursor:pointer;">
            <a href="admin_questions.php?odd=<?= $o['odd'] ?>"
               style="color:white; text-decoration:none; font-size:1.2rem;">
                🔹 ODD <?= $o['odd'] ?>
            </a>

            <a href="?delete=<?= $o['odd'] ?>"
               style="float:right; color:#ff4444; font-weight:bold;"
               onclick="return confirm('Supprimer complètement cet ODD ?')">
               Supprimer
            </a>
        </div>
    <?php endforeach; ?>

</div>

</body>
</html>
