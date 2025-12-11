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
            <style>
                .volume-box { display:flex; align-items:center; gap:10px; margin-left:20px; }
                .vol-icon { font-size:20px; color:white; }
                #volumeSlider { width:120px; }
            </style>
        </head>

        <body>

        <header class='header'>
            <div class='nav-container'>
                <a href='../index.html' class='logo'>INNOVATECH</a>

                <nav>
                    <a href='../index.html' class='neon-line'>Accueil</a>
                    <a href='quiz.php' class='neon-line'>Quiz</a>
                </nav>

                <div class='volume-box'>
                    <span class='vol-icon'>🔊</span>
                    <input type='range' id='volumeSlider' min='0' max='1' step='0.01' value='0.5'>
                </div>
            </div>
        </header>

        <audio id='quizMusic' autoplay loop>
            <source src='quiz_music.mp3' type='audio/mpeg'>
        </audio>

        <script>
            const music = document.getElementById('quizMusic');
            const volume = document.getElementById('volumeSlider');
            music.volume = 0.5;
            volume.addEventListener('input', ()=> music.volume = volume.value );
        </script>

        <div class='end-screen'>
            <h1 class='end-title'>Quiz terminé 🎉</h1>
            <p class='end-score'>Votre score : <strong>$score / $total</strong></p>

            <div class='end-buttons'>
                <a href='quiz.php?odd=$selected_odd&q=0&score=0' class='end-btn'>↻ Recommencer</a>
                <a href='../index.html' class='end-btn'>🏠 Accueil</a>
            </div>
        </div>

        </body>
        </html>";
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

    <style>
        .volume-box { display:flex; align-items:center; gap:10px; margin-left:20px; }
        .vol-icon { font-size:20px; color:white; }
        #volumeSlider { width:120px; }

        /* CHATBOT STYLES */
        #aiChatButton {
            position: fixed;
            bottom: 25px;
            right: 25px;
            background: var(--primary);
            color: black;
            padding: 15px;
            border-radius: 50%;
            font-size: 1.6rem;
            cursor: pointer;
            box-shadow: 0 0 15px var(--glow1);
            z-index: 9999;
        }

        #aiChatBox {
            position: fixed;
            bottom: 90px;
            right: 25px;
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
            border-radius: var(--radius) var(--radius) 0 0;
        }

        #aiChatMessages { flex: 1; padding: 10px; overflow-y: auto; font-size: 0.9rem; }
        #aiChatInput { width: 100%; padding: 10px; background: rgba(255,255,255,0.1); border: none; color:white; }
        #aiChatSend { width: 100%; padding: 10px; background: var(--primary); border: none; color:black; font-weight: 700; cursor:pointer; }
    </style>
</head>

<body>

<header class="header">
    <div class="nav-container">

        <a href="../index.html" class="logo">INNOVATECH</a>

        <nav>
            <a href="../index.html" class="neon-line">Accueil</a>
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
    volume.addEventListener("input", () => music.volume = volume.value );
</script>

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


<!-- FLOATING CHATBOT -->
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

// Toggle chatbot
chatBtn.addEventListener("click", () => {
    chatBox.style.display = chatBox.style.display === "none" ? "flex" : "none";
});

// Send message
sendBtn.addEventListener("click", async () => {

    let userText = input.value.trim();
    if (userText === "") return;

    messages.innerHTML += `<p><strong>Vous :</strong> ${userText}</p>`;
    input.value = "";

    let req = await fetch("hint_api.php", {
        method: "POST",
        headers: {"Content-Type": "application/json"},
        body: JSON.stringify({question: userText})
    });

    let data = await req.json();

    messages.innerHTML += `<p><strong>IA :</strong> ${data.hint}</p>`;
    messages.scrollTop = messages.scrollHeight;
});
</script>


</body>
</html>
