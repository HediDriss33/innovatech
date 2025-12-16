<?php
require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/../../Controller/QuizC.php');

$pdo = config::getConnexion();

$questions = $pdo->query("SELECT id_question, question FROM question ORDER BY id_question ASC")->fetchAll();

if (isset($_POST['add'])) {
    ReponseModel::add($_POST['id_question'], $_POST['reponse'], $_POST['vraie']);
}

if (isset($_POST['update'])) {
    ReponseModel::update(
        $_POST['id_reponse'],
        $_POST['id_question'],
        $_POST['reponse'],
        $_POST['vraie']
    );
}

if (isset($_GET['delete'])) {
    ReponseModel::delete($_GET['delete']);
}

$all = ReponseModel::getAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin – Réponses ODD</title>

    <!-- ✅ SEULE CORRECTION ICI -->
    <link rel="stylesheet" href="style_dark.css">

    <style>
        .container {
            max-width: 1100px;
            margin: 150px auto;
            padding: 2rem;
            border-radius: var(--radius-lg);
            background: rgba(20,25,35,0.55);
            backdrop-filter: blur(14px);
            border: 1px solid var(--card-border);
            box-shadow: 0 0 30px var(--glow1);
        }

        input, select {
            width: 100%;
            padding: 0.8rem;
            margin-bottom: 1rem;
            background: rgba(255,255,255,0.08);
            border-radius: var(--radius);
            border: 1px solid var(--card-border);
            color: white;
        }

        select {
            max-width: 500px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        button {
            padding: .9rem 1.4rem;
            background: var(--primary);
            color: black;
            border-radius: var(--radius);
            cursor: pointer;
            font-weight: bold;
            transition: .3s;
        }
        button:hover { transform: translateY(-3px); }

        table {
            width: 100%;
            margin-top: 1rem;
            border-collapse: collapse;
            color: white;
        }

        th {
            background: rgba(255,255,255,0.15);
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .del {
            color: #ff4f4f;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header class="header glass-card">
    <div class="nav-container">
        <a class="logo glow-text">INNOVATECH</a>
        <nav>
            <a href="index.html" class="neon-line">Accueil</a>
            <a href="admin_questions.php" class="neon-line">Questions</a>
            <a href="admin_reponses.php" class="neon-line">Réponses</a>
        </nav>
    </div>
</header>

<div class="container">
<h1>📝 Gestion des Réponses</h1>

<h2>➕ Ajouter une réponse</h2>

<form method="POST">

    <label>Choisir la question :</label>
    <select name="id_question" required>
        <option value="">-- Sélectionner une question --</option>

        <?php foreach ($questions as $q): ?>
            <option value="<?= $q['id_question'] ?>"
                title="<?= htmlspecialchars($q['question']) ?>">
                <?= $q['id_question'] . " - " . htmlspecialchars($q['question']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>Texte de la réponse :</label>
    <input type="text" name="reponse" required>

    <label>Correcte ? (1 = oui, 0 = non)</label>
    <input type="number" name="vraie" min="0" max="1" required>

    <button type="submit" name="add">Ajouter</button>
</form>

<hr style="margin:2rem 0; opacity:.3;">

<h2>📄 Liste des réponses</h2>

<table>
    <tr>
        <th>ID Réponse</th>
        <th>ID Question</th>
        <th>Réponse</th>
        <th>Correcte ?</th>
        <th>Modifier</th>
        <th>Supprimer</th>
    </tr>

    <?php foreach ($all as $r): ?>
    <tr>
        <td><?= $r['id_reponse'] ?></td>
        <td><?= $r['id_question'] ?></td>
        <td><?= $r['reponse'] ?></td>
        <td><?= $r['vraie'] ?></td>

        <td>
            <form method="POST">
                <input type="hidden" name="id_reponse" value="<?= $r['id_reponse'] ?>">

                <select name="id_question" required>
                    <?php foreach ($questions as $q): ?>
                        <option value="<?= $q['id_question'] ?>"
                            <?= ($q['id_question'] == $r['id_question']) ? "selected" : "" ?>
                            title="<?= htmlspecialchars($q['question']) ?>">
                            <?= $q['id_question'] . " - " . htmlspecialchars($q['question']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="reponse" value="<?= $r['reponse'] ?>" required>

                <input type="number" name="vraie" min="0" max="1" value="<?= $r['vraie'] ?>" required>

                <button name="update">Modifier</button>
            </form>
        </td>

        <td>
            <a class="del" href="?delete=<?= $r['id_reponse'] ?>"
               onclick="return confirm('Supprimer cette réponse ?')">❌</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</div>

</body>
</html>
