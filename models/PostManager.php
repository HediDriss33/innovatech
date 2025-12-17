<?php
require_once __DIR__ . '/../config/db.php'; 

class PostManager {
    private $pdo;

    public function __construct() {
        global $pdo; 
        $this->pdo = $pdo;
    }

    // --- POSTS ---

    public function getAllPosts($orderClause = "ORDER BY created_at DESC") {
        $stmt = $this->pdo->query("SELECT posts.*, utilisateur.nom AS pseudo, 
                                    (SELECT COUNT(*) FROM likes WHERE post_id = posts.id) as likes_count 
                                    FROM posts 
                                    JOIN utilisateur ON posts.user_id = utilisateur.id_utilisateur 
                                    $orderClause");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPost($id) {
        $req = $this->pdo->prepare("
            SELECT p.*, u.nom as pseudo, 
            (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count 
            FROM posts p 
            JOIN utilisateur u ON p.user_id = u.id_utilisateur 
            WHERE p.id = ?
        ");
        $req->execute([$id]);
        return $req->fetch(PDO::FETCH_ASSOC);
    }

    public function createPost($userId, $title, $content) {
        $stmt = $this->pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $title, $content]);
    }

    public function deletePost($id) {
        $this->pdo->prepare("DELETE FROM likes WHERE post_id = ?")->execute([$id]);
        $this->pdo->prepare("DELETE FROM comments WHERE post_id = ?")->execute([$id]);
        
        try {
            $this->pdo->prepare("DELETE FROM reports WHERE post_id = ?")->execute([$id]);
        } catch (Exception $e) {}
        
        $stmt = $this->pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    }

    public function updatePost($id, $title, $content) {
        $stmt = $this->pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([$title, $content, $id]);
    }
    
    // --- COMMENTAIRES ---

    public function getComments($postId) {
        $req = $this->pdo->prepare("SELECT c.*, u.nom as pseudo, c.user_id as id_utilisateur 
                                    FROM comments c 
                                    JOIN utilisateur u ON c.user_id = u.id_utilisateur 
                                    WHERE c.post_id = ? 
                                    ORDER BY c.created_at DESC");
        $req->execute([$postId]);
        return $req->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addComment($postId, $userId, $content) {
        $req = $this->pdo->prepare("INSERT INTO comments (post_id, user_id, content, created_at) VALUES (?, ?, ?, NOW())");
        $req->execute([$postId, $userId, $content]);
    }

    public function deleteComment($id) {
    // On s'assure que $id est bien l'identifiant unique du commentaire
        $stmt = $this->pdo->prepare("DELETE FROM comments WHERE id = ?");
        $return = $stmt->execute([$id]);
        return $return; // Retourne true si la requête a fonctionné
    }

    // MÉTHODE RÉAJOUTÉE ICI POUR CORRIGER L'ERREUR
    public function getCommentById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM comments WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // --- LIKES ---

    public function hasUserLiked($postId, $userId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$postId, $userId]);
        return $stmt->fetchColumn() > 0;
    }

    public function updateLike($postId, $userId, $status) {
        if ($status === 'like') {
            $req = $this->pdo->prepare("INSERT IGNORE INTO likes (post_id, user_id) VALUES (?, ?)");
            $req->execute([$postId, $userId]);
        } else {
            $req = $this->pdo->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
            $req->execute([$postId, $userId]);
        }
    }

    // --- REPORTS ---

    public function addReport($postId, $userId, $reason) {
        $stmt = $this->pdo->prepare("INSERT INTO reports (post_id, reporter_id, reason) VALUES (?, ?, ?)");
        $stmt->execute([$postId, $userId, $reason]);
    }

    public function getAllReports() {
        $sql = "SELECT r.*, p.title AS post_title, u.nom AS reporter_pseudo
                FROM reports r 
                LEFT JOIN posts p ON r.post_id = p.id 
                LEFT JOIN utilisateur u ON r.reporter_id = u.id_utilisateur 
                ORDER BY r.reported_at DESC";
        return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }
}