<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>INNOVATECH – Admin Quiz</title>

    <link rel="stylesheet" href="/integration/innovaTech/quiz_web/view/style/style_dark.css">

    <style>
        /* ===== GLOBAL ===== */
        body {
            margin: 0;
            display: flex;
            background: hsl(218, 48%, 7%);
            font-family: 'Inter', sans-serif;
            color: white;
            height: 100vh;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: rgba(20, 25, 35, 0.75);
            backdrop-filter: blur(14px);
            border-right: 1px solid hsl(220 40% 20%);
            padding: 2rem 1rem;
            position: fixed;
            box-shadow: 5px 0 30px rgba(0,0,0,.4);
        }

        .sidebar h2 {
            font-size: 1.4rem;
            margin-bottom: 1.8rem;
            color: hsl(157, 100%, 50%);
            text-align: center;
            letter-spacing: .5px;
        }

        .sidebar a {
            display: block;
            padding: 13px 14px;
            border-radius: 12px;
            text-decoration: none;
            margin-bottom: 12px;
            font-weight: bold;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            transition: 0.25s ease;
        }

        .sidebar a:hover {
            background: hsl(157, 100%, 50%);
            color: black;
            transform: translateX(6px);
            box-shadow: 0 0 15px hsl(157 100% 50% / 0.6);
        }

        /* ===== CONTENT ===== */
        .content {
            margin-left: 260px;
            padding: 0 2rem;
            width: 70%; /* content area as requested */
            max-width: calc(100% - 260px);
            height: 100vh;
            background: radial-gradient(
                circle at top,
                hsl(218 48% 10%),
                hsl(218 48% 6%)
            );
        }

        iframe {
            width: 100%;
            height: 100%;
            border: none;
            background: transparent;
        }

        /* ===== ERROR BOX ===== */
        #errorGlobal {
            background: rgba(255, 0, 0, 0.18);
            padding: 14px 16px;
            color: #ff4f60;
            font-weight: bold;
            border-left: 4px solid #ff4f60;
            display: none;
            margin: 12px;
            border-radius: 8px;
            font-size: 14px;
            box-shadow: 0 0 12px rgba(255,79,96,.35);
        }
    </style>
</head>

<body>

<div class="sidebar">
    <h2>⚙️ Admin Quiz</h2>
    <a href="admin_odd.php" target="frame">⚡ Gérer les ODD</a>
    <a href="admin_questions.php" target="frame">❓ Gérer les Questions</a>
    <a href="admin_reponse.php" target="frame">📝 Gérer les Réponses</a>
    <a href="data_dashboard.php" target="frame">📊 Data Analyst Dashboard</a>

    <hr style="opacity:.3;margin:22px 0;">

    <a href="admin.php">🏠 Retour au Dashboard</a>
</div>

<div class="content">
    <iframe name="frame" src="admin_odd.php"></iframe>
    <div id="errorGlobal"></div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const iframe = document.querySelector("iframe");
    const errorBox = document.getElementById("errorGlobal");

    iframe.addEventListener("load", function () {

        // Try to inject the BackOffice stylesheet into the iframe so inner pages inherit styles
        try {
            let idoc = iframe.contentDocument || iframe.contentWindow.document;
            if (idoc) {
                // use absolute path to avoid relative resolution issues
                const cssHref = '/integration/innovaTech/quiz_web/view/style/style_dark.css';
                const already = idoc.querySelector('link[href="' + cssHref + '"]') || idoc.querySelector('link[href$="style_dark.css"]');
                if (!already) {
                    let link = idoc.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = cssHref;
                    // append to head if exists, otherwise to documentElement
                    if (idoc.head) idoc.head.appendChild(link);
                    else idoc.documentElement.appendChild(link);
                }
            }
        } catch (err) {
            console.warn('Could not inject CSS into iframe:', err);
        }

        let doc = iframe.contentDocument || iframe.contentWindow.document;
        let form = doc.querySelector("form");

        if (!form) return;

        form.setAttribute("novalidate", true);

        errorBox.style.display = "none";
        errorBox.innerHTML = "";

        form.addEventListener("submit", function (e) {

            let errors = [];

            let oddField =
                doc.querySelector("input[name*='num'], input[name*='odd'], input[placeholder*='Num'], input[placeholder*='num']");

            if (oddField) {
                let val = oddField.value.trim();

                if (val === "") {
                    errors.push("❌ Le numéro ODD est obligatoire.");
                } else if (isNaN(val)) {
                    errors.push("⚠️ Le numéro ODD doit être un nombre.");
                } else if (parseInt(val) < 1 || parseInt(val) > 17) {
                    errors.push("⚠️ Le numéro ODD doit être entre 1 et 17.");
                }
            }

            doc.querySelectorAll("input[type='text'], textarea").forEach(field => {

                if (field === oddField) return;

                let name = field.getAttribute("placeholder") || field.name || "champ";

                if (field.value.trim() === "") {
                    errors.push(`❌ Le champ "${name}" est obligatoire.`);
                } else if (field.value.trim().length < 3) {
                    errors.push(`⚠️ Le champ "${name}" doit contenir au moins 3 caractères.`);
                }
            });

            if (errors.length > 0) {
                e.preventDefault();
                errorBox.innerHTML = errors.join("<br>");
                errorBox.style.display = "block";
                return;
            }

            errorBox.style.display = "none";
        });
    });
});
</script>

</body>
</html>