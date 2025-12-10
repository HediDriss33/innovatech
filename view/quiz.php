<?php
require_once __DIR__ . "/../view/config.php";

$pdo = config::getConnexion();


$odds = $pdo->query("SELECT DISTINCT odd FROM question ORDER BY odd ASC")->fetchAll();


$odd_names = [
    4  => "🌱 Éducation de qualité",
    10 => "⚖️ Réduction des inégalités",
    12 => "♻️ Consommation responsable",
    16 => "🕊️ Paix & Justice"
];

$selected_odd = $_GET['odd'] ?? null;
$current_index = intval($_GET['q'] ?? 0);

if ($selected_odd) {
    $q = $pdo->prepare("SELECT * FROM question WHERE odd = :o ORDER BY id_question ASC");
    $q->execute(["o" => $selected_odd]);
    $questions = $q->fetchAll();

    
    if ($current_index >= count($questions)) {

        $score = $_GET['score'] ?? 0;
        $total = count($questions);

        echo "
        <!DOCTYPE html>
        <html lang='fr'>
        <head>
            <meta charset='UTF-8'>
            <title>Résultat du Quiz</title>
            <link rel='stylesheet' href='../style/style_dark.css'>
        </head>

        <body>

        <header class='header'>
            <div class='nav-container'>
                <a href='../index.html' class='logo'>INNOVATECH</a>
                <nav>
                    <a href='../index.html' class='neon-line'>Accueil</a>
                    <a href='quiz.php' class='neon-line'>Quiz</a>
                </nav>
            </div>
        </header>

        <div class='end-screen'>
            <h1 class='end-title'>Quiz terminé 🎉</h1>
            <p class='end-score'>Votre score : <strong>$score / $total</strong></p>

            <div class='end-buttons'>
                <a href='quiz.php?odd=$selected_odd&q=0&score=0' class='end-btn'>↻ Recommencer</a>
                <a href='../index.html' class='end-btn'>🏠 Accueil</a>
            </div>
        </div>

        </body>
        </html>
        ";
        exit;
    }

    
    $current_question = $questions[$current_index];

    
    $r = $pdo->prepare("SELECT * FROM reponse WHERE id_question = :id ORDER BY id_reponse ASC");
    $r->execute(["id" => $current_question["id_question"]]);
    $reponses = $r->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Quiz ODD – INNOVATECH</title>
    <link rel="stylesheet" href="../style/style_dark.css">
</head>

<body>

<header class="header">
    <div class="nav-container">
        <a href="../index.html" class="logo">INNOVATECH</a>
        <nav>
            <a href="../index.html" class="neon-line">Accueil</a>
            <a href="quiz.php" class="neon-line">Quiz</a>
        </nav>
    </div>
</header>

<?php if (!$selected_odd): ?>


<div class="odd-buttons">
    <?php foreach ($odds as $o): ?>
        <a class="odd-btn" href="quiz.php?odd=<?= $o['odd'] ?>&q=0&score=0">
            <?= $odd_names[$o['odd']] ?? ('ODD '.$o['odd']) ?>
        </a>
    <?php endforeach; ?>
</div>

<?php else: ?>

<div class="question-card">
    <h2><?= htmlspecialchars($current_question['question']) ?></h2>

    <form method="GET">
        <input type="hidden" name="odd" value="<?= $selected_odd ?>">
        <input type="hidden" name="q" value="<?= $current_index + 1 ?>">
        <input type="hidden" id="scoreInput" name="score" value="<?= $_GET['score'] ?? 0 ?>">

        <?php foreach ($reponses as $rep): ?>
            <div class="answer-option"
                 onclick="selectAnswer(this, <?= $rep['vraie'] ?>)">
                <?= htmlspecialchars($rep['reponse']) ?>
            </div>
        <?php endforeach; ?>

        <button type="submit" class="next-btn">Suivant →</button>
    </form>
</div>

<?php endif; ?>

<script>
let selected = null;

function selectAnswer(el, isCorrect) {
    if (selected) selected.classList.remove("selected");

    selected = el;
    selected.classList.add("selected");

    if (isCorrect == 1) {
        let scoreBox = document.getElementById("scoreInput");
        scoreBox.value = parseInt(scoreBox.value) + 1;
    }
}
</script>

</body>
</html>
