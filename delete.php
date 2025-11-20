<?php
require_once 'db.php';

$current_user_id = 3; 
// -----------------------------------------------------------------------

// 1. Vérification : L'utilisateur est-il vraiment ADMIN ?
// On interroge la base pour vérifier le rôle de celui qui demande la suppression
$stmt = $pdo->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$current_user_id]);
$user = $stmt->fetch();

if (!$user || $user['role'] !== 'admin') {
    die("Accès refusé. Vous n'avez pas les droits d'administration.");
}


if (isset($_GET['type']) && isset($_GET['id'])) {
    
    $type = $_GET['type'];
    $id = (int)$_GET['id'];

    if ($type === 'post') {
        
        $stmt = $pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: forum.php');
        exit;

    } elseif ($type === 'comment') {
        
        $stmtCheck = $pdo->prepare("SELECT post_id FROM comments WHERE id = ?");
        $stmtCheck->execute([$id]);
        $comment = $stmtCheck->fetch();
        $post_id = $comment['post_id'];

        
        $stmt = $pdo->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->execute([$id]);
        
        
        header('Location: post_detail.php?id=' . $post_id);
        exit;
    }
}


header('Location: forum.php');
?>
