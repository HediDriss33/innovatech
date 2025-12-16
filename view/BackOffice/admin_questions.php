<?php
// ✅ CHEMINS CORRECTS (rien d'autre changé)
require_once __DIR__ . "/../../config.php";
require_once __DIR__ . "/../../Model/QuizModel.php";

if (isset($_POST['add'])) {
    QuestionModel::add($_POST['question'], $_POST['odd']);
}

if (isset($_POST['update'])) {
    QuestionModel::update($_POST['id_question'], $_POST['question'], $_POST['odd']);
}

if (isset($_GET['delete'])) {
    QuestionModel::delete($_GET['delete']);
}

$all = QuestionModel::getAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin – Questions ODD</title>

    <!-- ✅ CSS ANCIEN – chemin corrigé seulement -->
    <link rel="stylesheet" href="style_dark.css">

    <style>
        .container {
            max-width: 1100px;
            margin: 160px auto;
            padding: 2rem;
            border-radius: var(--radius-lg);
            background: rgba(20,25,35,0.55);
            backdrop-filter: blur(14px);
            border: 1px solid var(--card-border);
            box-shadow: 0 0 35px var(--glow1);
        }

        h1, h2 {
            text-shadow: 0 0 12px var(--glow1);
            margin-bottom: 1rem;
        }

        input, select {
            width: 100%;
            padding: .8rem;
            background: rgba(255,255,255,0.07);
            color: white;
            border: 1px solid var(--card-border);
            border-radius: var(--radius);
            margin-bottom: 1rem;
        }

        button {
            padding: .9rem 1.4rem;
            background: var(--primary);
            border-radius: var(--radius);
            color: black;
            font-weight: bold;
            cursor: pointer;
            transition: .3s;
        }
        button:hover {
            background: var(--primary-dark);
            transform: translateY(-3px);
        }

        table {
            width: 100%;
            margin-top: 1.4rem;
            border-collapse: collapse;
            color: white;
        }

        th {
            background: rgba(255,255,255,0.15);
            padding: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.12);
        }

        td {
            padding: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .del {
            color: #ff5757;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>

<body>

<header class="header">
    <div class="nav-container">
        <a class="logo">INNOVATECH</a>
        <nav>
            <a href="index.php" class="neon-line">Accueil</a>
            <a href="admin_questions.php" class="neon-line">Questions</a>
            <a href="admin_reponse.php" class="neon-line">Réponses</a>
        </nav>
    </div>
</header>

<div class="container">

    <h1>📌 Gestion des Questions ODD</h1>

    <h2>➕ Ajouter une question</h2>

    <form method="POST">
        <label>Question :</label>
        <input type="text" name="question" required>

        <label>Numéro ODD :</label>
        <input type="number" name="odd" required>

        <button type="submit" name="add">Ajouter</button>
    </form>

    <hr style="margin:2rem 0; opacity:0.3;">

    <h2>📄 Questions existantes</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Question</th>
            <th>ODD</th>
            <th>Modifier</th>
            <th>Supprimer</th>
        </tr>

        <?php foreach ($all as $q): ?>
        <tr>
            <td><?= $q['id_question'] ?></td>
            <td><?= $q['question'] ?></td>
            <td><?= $q['odd'] ?></td>

            <td>
                <form method="POST">
                    <input type="hidden" name="id_question" value="<?= $q['id_question'] ?>">
                    <input type="text" name="question" value="<?= $q['question'] ?>" required>
                    <input type="number" name="odd" value="<?= $q['odd'] ?>" required>
                    <button name="update">Modifier</button>
                </form>
            </td>

            <td>
                <a class="del"
                   onclick="return confirm('Supprimer cette question ?')"
                   href="?delete=<?= $q['id_question'] ?>">❌</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

</div>

</body>
</html>
