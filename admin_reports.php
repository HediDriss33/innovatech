<?php
if (file_exists('../frontoffice/db.php')) {
    require_once '../frontoffice/db.php';
} elseif (file_exists('../db.php')) {
    require_once '../db.php'; 
} else {
    require_once 'db.php'; 
}


$current_user_id = 3; // Simulation Admin
$stmtUser = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmtUser->execute([$current_user_id]);
$user = $stmtUser->fetch();

if (!$user || $user['role'] !== 'admin') {
    die("<h2 style='color:white; text-align:center; margin-top:50px;'>Accès Interdit</h2>");
}


if (isset($_GET['delete_report'])) {
    $stmtDel = $pdo->prepare("DELETE FROM reports WHERE id = ?");
    $stmtDel->execute([(int)$_GET['delete_report']]);
    header('Location: admin_reports.php');
    exit;
}


$sql = "SELECT reports.id as report_id, reports.reason, reports.created_at,
               users.pseudo as reporter_name,
               posts.id as post_id, posts.title as post_title
        FROM reports
        JOIN users ON reports.user_id = users.id
        JOIN posts ON reports.post_id = posts.id
        ORDER BY reports.created_at DESC";
$stmt = $pdo->query($sql);
$reports = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Signalements</title>
    <link rel="stylesheet" href="../frontoffice/style.css">
</head>
<body>

    <header class="glass-card">
        <nav class="container">
            <a href="#" class="logo glow-text">Back-Office</a>
            <a href="../frontoffice/forum.php" class="cta-button">Retour au Site</a>
        </nav>
    </header>

    <main class="container">
        <div style="margin-top: 60px;">
            <h1 class="glow-text">🚨 Gestion des Signalements</h1>
            <p style="color: #aaa;">Tableau de bord de modération</p>

            <?php if (count($reports) == 0): ?>
                <div class="glass-card" style="padding: 40px; text-align: center; margin-top: 30px;">
                    <h3 style="color: #4ade80;">✅ Tout est propre !</h3>
                    <p>Aucun signalement à traiter pour le moment.</p>
                </div>
            <?php else: ?>

                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Auteur du signalement</th>
                            <th>Raison</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($reports as $report): ?>
                        <tr>
                            <td><?php echo date('d/m H:i', strtotime($report['created_at'])); ?></td>
                            <td>
                                <span style="color: white; font-weight: bold;">
                                    <?php echo htmlspecialchars($report['reporter_name']); ?>
                                </span>
                            </td>
                            <td>
                                <span style="color: #ef4444; font-weight: bold;">
                                    <?php echo htmlspecialchars($report['reason']); ?>
                                </span>
                                <br>
                                <small style="color: #888;">Sur le post : <?php echo htmlspecialchars($report['post_title']); ?></small>
                            </td>
                            <td>
                                <div style="display: flex; gap: 10px;">
                                    <a href="../frontoffice/post_detail.php?id=<?php echo $report['post_id']; ?>" class="cta-button" style="padding: 5px 15px; font-size: 0.8rem;">
                                        Voir
                                    </a>
                                    <a href="admin_reports.php?delete_report=<?php echo $report['report_id']; ?>" 
                                       class="btn-delete"
                                       onclick="return confirm('Ignorer ce signalement ?');">
                                       Ignorer
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

            <?php endif; ?>
        </div>
    </main>

</body>
</html>
