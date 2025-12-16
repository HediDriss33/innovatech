<?php
require_once(__DIR__ . '/../../config.php');

$pdo = config::getConnexion();

$odds = $pdo->query("SELECT DISTINCT odd FROM question ORDER BY odd ASC")->fetchAll(PDO::FETCH_ASSOC);

$odd_names = [
    4  => "🌱 Éducation de qualité",
    10 => "⚖️ Réduction des inégalités",
    12 => "♻️ Consommation responsable",
    16 => "🕊️ Paix & Justice"
];

$selected_odd  = $_GET['odd'] ?? null;
$current_index = intval($_GET['q'] ?? 0);
$current_score = intval($_GET['score'] ?? 0);

if ($selected_odd) {

    $q = $pdo->prepare("SELECT * FROM question WHERE odd = :o ORDER BY id_question ASC");
    $q->execute(["o" => $selected_odd]);
    $questions = $q->fetchAll(PDO::FETCH_ASSOC);

    if ($current_index >= count($questions)) {
        $total = count($questions);
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <title>Résultat du Quiz</title>
            <link rel="stylesheet" href="style_dark.css">
        </head>
        <body>

        <header class="header">
            <div class="nav-container">
                <a href="../index.php" class="logo">INNOVATECH</a>
                <nav>
                    <a href="../index.php" class="neon-line">Accueil</a>
                    <a href="quiz.php" class="neon-line">Quiz</a>
                </nav>
            </div>
        </header>

        <div class="end-screen">
            <h1 class="end-title">Quiz terminé 🎉</h1>
            <p class="end-score">Votre score : <strong><?= $current_score ?> / <?= $total ?></strong></p>

            <div class="end-buttons">
                <a href="quiz.php" class="end-btn">↻ Recommencer</a>
                <a href="../index.php" class="end-btn">🏠 Accueil</a>
            </div>
        </div>

        </body>
        </html>
        <?php
        exit;
    }

    $current_question = $questions[$current_index];

    $r = $pdo->prepare("SELECT * FROM reponse WHERE id_question = :id ORDER BY id_reponse ASC");
    $r->execute(["id" => $current_question["id_question"]]);
    $reponses = $r->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Quiz ODD – INNOVATECH</title>
    <link rel="stylesheet" href="style_dark.css">

    <style>
        /* CHATBOT BUTTON - BOTTOM LEFT */
        #aiChatButton {
            position: fixed;
            bottom: 25px;
            left: 25px;
            width: 60px;
            height: 60px;
            background: var(--primary);
            color: black;
            border-radius: 50%;
            font-size: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 0 18px var(--glow1);
            z-index: 9999;
            transition: transform 0.2s ease;
        }

        #aiChatButton:hover {
            transform: scale(1.1);
        }

        #aiChatBox {
            position: fixed;
            bottom: 100px;
            left: 25px;
            width: 320px;
            height: 380px;
            background: rgba(20,25,35,0.95);
            border-radius: var(--radius-lg);
            border: 1px solid var(--card-border);
            box-shadow: 0 0 20px var(--glow1);
            display: none;
            flex-direction: column;
            z-index: 9999;
        }

        #aiChatHeader {
            padding: 12px;
            background: var(--primary);
            color: black;
            font-weight: 700;
            text-align: center;
        }

        #aiChatMessages {
            flex: 1;
            padding: 10px;
            overflow-y: auto;
            font-size: 0.9rem;
            color: white;
        }

        #aiChatInput {
            width: 100%;
            padding: 10px;
            border: none;
            background: rgba(255,255,255,0.1);
            color: white;
        }

        #aiChatSend {
            width: 100%;
            padding: 10px;
            border: none;
            background: var(--primary);
            color: black;
            font-weight: 700;
            cursor: pointer;
        }
    </style>
</head>

<body>

<header class="header">
    <div class="nav-container">

        <a href="../index.php" class="logo">INNOVATECH</a>

        <nav>
            <a href="../index.php" class="neon-line">Accueil</a>
            <a href="quiz.php" class="neon-line">Quiz</a>
        </nav>

        <div class="volume-box">
            <span class="vol-icon">🔊</span>
            <input type="range" id="volumeSlider" min="0" max="1" step="0.01" value="0.5">
        </div>

    </div>
</header>

<audio id="quizMusic" autoplay loop>
    <source src="quiz_music.mp3" type="audio/mpeg">
</audio>

<script>
const music = document.getElementById("quizMusic");
const volume = document.getElementById("volumeSlider");
music.volume = 0.5;
volume.addEventListener("input", () => music.volume = volume.value);
</script>

<?php if (!$selected_odd): ?>

<div class="odd-buttons">
    <?php foreach ($odds as $o): ?>
        <a class="odd-btn" href="quiz.php?odd=<?= $o['odd'] ?>&q=0&score=0">
            <?= $odd_names[$o['odd']] ?? 'ODD '.$o['odd'] ?>
        </a>
    <?php endforeach; ?>
</div>

<?php else: ?>

<div class="question-card">
    <h2><?= htmlspecialchars($current_question['question']) ?></h2>

    <form method="GET">
        <input type="hidden" name="odd" value="<?= $selected_odd ?>">
        <input type="hidden" name="q" value="<?= $current_index + 1 ?>">
        <input type="hidden" name="score" id="scoreInput" value="<?= $current_score ?>">

        <?php foreach ($reponses as $rep): ?>
            <div class="answer-option" onclick="selectAnswer(this, <?= $rep['vraie'] ?>)">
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
        document.getElementById("scoreInput").value++;
    }
}
</script>

<!-- CHATBOT -->
<div id="aiChatButton">🤖</div>

<div id="aiChatBox">
    <div id="aiChatHeader">Assistant IA – Hint</div>
    <div id="aiChatMessages"></div>
    <input type="text" id="aiChatInput" placeholder="Pose ta question...">
    <button id="aiChatSend">Envoyer</button>
</div>

<script>
const chatBtn = document.getElementById("aiChatButton");
const chatBox = document.getElementById("aiChatBox");
const sendBtn = document.getElementById("aiChatSend");
const messages = document.getElementById("aiChatMessages");
const input = document.getElementById("aiChatInput");

chatBtn.onclick = () => {
    chatBox.style.display = chatBox.style.display === "flex" ? "none" : "flex";
};

sendBtn.onclick = async () => {
    let text = input.value.trim();
    if (!text) return;

    messages.innerHTML += `<p><strong>Vous :</strong> ${text}</p>`;
    input.value = "";

    let res = await fetch("hint_api.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({question: text})
    });

    let data = await res.json();
    messages.innerHTML += `<p><strong>IA :</strong> ${data.hint}</p>`;
    messages.scrollTop = messages.scrollHeight;
};
</script>

</body>
</html>