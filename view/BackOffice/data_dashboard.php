<?php
require_once __DIR__ . "/../../config.php";
$pdo = config::getConnexion();


$total_questions = $pdo->query("SELECT COUNT(*) AS total FROM question")->fetch()['total'];


$odd_stats = $pdo->query("
    SELECT odd, COUNT(*) AS total
    FROM question
    GROUP BY odd
    ORDER BY odd ASC
")->fetchAll();


$answer_stats = $pdo->query("
    SELECT q.id_question, q.question, COUNT(r.id_reponse) AS total_reponses
    FROM question q
    LEFT JOIN reponse r ON q.id_question = r.id_question
    GROUP BY q.id_question
")->fetchAll();


$quality_check = $pdo->query("
    SELECT q.id_question, q.question,
           SUM(r.vraie) AS total_correctes
    FROM question q
    LEFT JOIN reponse r ON q.id_question = r.id_question
    GROUP BY q.id_question
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Data Analyst Dashboard</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    body{
        background: linear-gradient(135deg, #0b1221, #0a1a2b);
        font-family: 'Poppins', sans-serif;
        color:white;
        padding: 30px;
    }

    .dashboard-card {
        background: rgba(17, 24, 39, 0.92);
        padding: 40px;
        border-radius: 22px;
        max-width: 1100px;
        margin: auto;
        box-shadow: 0 0 25px rgba(0,255,155,0.12);
        border: 1px solid rgba(0,255,155,0.15);
    }

    .dashboard-card h1 {
        text-align:center;
        color:#8affd4;
        font-size:30px;
        margin-bottom:30px;
        text-shadow:0 0 8px #00ffbb;
    }

    h2 {
        color: #a6ffe0;
        margin-top: 35px;
        border-left: 4px solid #00ffbb;
        padding-left: 12px;
        font-size: 20px;
        text-shadow: 0 0 8px #00ffbb;
    }

    .kpi-box {
        display: flex;
        gap: 20px;
        margin-bottom: 25px;
    }

    .kpi {
        flex: 1;
        background: #1b2535;
        border-radius: 15px;
        padding: 22px;
        text-align: center;
        border: 1px solid rgba(0,255,180,0.2);
        box-shadow: 0 0 15px rgba(0,255,155,0.12);
    }

    .kpi h3 {
        color: #8affd4;
        margin-bottom: 10px;
    }

    .kpi p {
        font-size: 28px;
        color: #c8ffe9;
    }

    table {
        width: 100%;
        margin-top: 15px;
        border-collapse: collapse;
        background: #1a2433;
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(0,255,155,0.16);
    }

    th {
        padding: 14px;
        background: #0f172a;
        color: #98ffe0;
        font-size: 14px;
        border-bottom: 1px solid rgba(0,255,140,0.18);
    }

    td {
        padding: 12px;
        color: #d7fff0;
        border-bottom: 1px solid rgba(0,255,140,0.1);
    }

    tr:hover {
        background: #243044;
    }

    .ok {
        color: #59ffb1;
        text-shadow: 0 0 6px #59ffb1;
        font-weight:bold;
    }

    .warning {
        color: #ffd659;
        text-shadow: 0 0 6px #ffd659;
        font-weight:bold;
    }

    .danger {
        color: #ff6b6b;
        text-shadow: 0 0 6px #ff6b6b;
        font-weight:bold;
    }

    canvas {
        background: #0f172a;
        padding: 20px;
        border-radius: 14px;
        box-shadow: 0 0 20px rgba(0,255,155,0.15);
    }
</style>

</head>
<body>


<div class="dashboard-card">

<h1>📊 Data Analyst Dashboard</h1>

<div class="kpi-box">
    <div class="kpi">
        <h3>Total Questions</h3>
        <p><?= $total_questions ?></p>
    </div>

    <div class="kpi">
        <h3>ODD Distincts</h3>
        <p><?= count($odd_stats) ?></p>
    </div>
</div>

<h2>📈 Nombre de questions par ODD</h2>
<canvas id="oddChart" height="100"></canvas>

<script>
const oddLabels = [
    <?php foreach ($odd_stats as $o) echo "'ODD ".$o['odd']."'," ?>
];

const oddValues = [
    <?php foreach ($odd_stats as $o) echo $o['total']."," ?>
];

new Chart(document.getElementById('oddChart'), {
    type: 'bar',
    data: {
        labels: oddLabels,
        datasets: [{
            label: "Questions",
            data: oddValues,
            backgroundColor:"#00ffbb",
        }]
    }
});
</script>

<h2>📝 Nombre de réponses par question</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Question</th>
        <th>Total réponses</th>
    </tr>
    <?php foreach ($answer_stats as $a): ?>
        <tr>
            <td><?= $a['id_question'] ?></td>
            <td><?= htmlspecialchars($a['question']) ?></td>
            <td><?= $a['total_reponses'] ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h2>⚠️ Audit Qualité des Questions</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Question</th>
        <th>Correctes</th>
        <th>Statut</th>
    </tr>

    <?php foreach ($quality_check as $qc): ?>
        <tr>
            <td><?= $qc['id_question'] ?></td>
            <td><?= htmlspecialchars($qc['question']) ?></td>
            <td><?= $qc['total_correctes'] ?></td>
            <td>
                <?php
                if ($qc['total_correctes'] == 0)
                    echo "<span class='danger'>❌ Aucune bonne réponse</span>";
                else if ($qc['total_correctes'] > 1)
                    echo "<span class='warning'>⚠️ Plusieurs bonnes réponses</span>";
                else
                    echo "<span class='ok'>✔ Correct</span>";
                ?>
            </td>
        </tr>
    <?php endforeach; ?>
</table>

</div>

</body>
</html>
