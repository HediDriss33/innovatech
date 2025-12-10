<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>INNOVATECH – Admin Quiz</title>

    
    <link rel="stylesheet" href="/quiz_web/style/style_dark.css">

    <style>
        body {
            margin: 0;
            display: flex;
            background: hsl(218, 48%, 7%);
            font-family: 'Inter', sans-serif;
            color: white;
            height: 100vh;
        }

        
        .sidebar {
            width: 260px;
            height: 100vh;
            background: rgba(20, 25, 35, 0.75);
            backdrop-filter: blur(14px);
            border-right: 1px solid hsl(220 40% 20%);
            padding: 2rem 1rem;
            position: fixed;
        }

        .sidebar h2 {
            font-size: 1.4rem;
            margin-bottom: 1.5rem;
            color: hsl(157, 100%, 50%);
            text-align: center;
        }

        .sidebar a {
            display: block;
            padding: 12px;
            border-radius: 10px;
            text-decoration: none;
            margin-bottom: 10px;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: 0.3s;
        }

        .sidebar a:hover {
            background: hsl(157, 100%, 50%);
            color: black;
            transform: translateX(5px);
        }

       
        .content {
            margin-left: 260px;
            padding: 0;
            width: calc(100% - 260px);
            height: 100vh;
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
    </style>
</head>

<body>


<div class="sidebar">
    <h2>⚙️ Admin Quiz</h2>

    
    <a href="/quiz_web/view/admin_odd.php" target="frame">⚡ Gérer les ODD</a>
    <a href="/quiz_web/admin_questions.php" target="frame">❓ Gérer les Questions</a>
    <a href="/quiz_web/admin_reponse.php" target="frame">📝 Gérer les Réponses</a>

    <hr style="opacity: .3; margin:20px 0;">

    <a href="/quiz_web/index.html">🏠 Retour au site</a>
</div>


<div class="content">
    
    <iframe name="frame" src="/quiz_web/view/admin_odd.php"></iframe>
</div>

</body>
</html>
