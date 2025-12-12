<?php
require_once 'models/Database.php';

class PostManager {
    private $pdo;

    public function __construct() {
        $db = new Database();
        $this->pdo = $db->getConnection();
    }

    public function getAllPosts($orderClause = "ORDER BY created_at DESC") {
        $stmt = $this->pdo->query("SELECT posts.*, users.pseudo, posts.likes_count FROM posts JOIN users ON posts.user_id = users.id $orderClause");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getPost($id) {
        $stmt = $this->pdo->prepare("SELECT posts.*, users.pseudo, posts.likes_count FROM posts JOIN users ON posts.user_id = users.id WHERE posts.id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createPost($userId, $title, $content) {
        $stmt = $this->pdo->prepare("INSERT INTO posts (user_id, title, content) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $title, $content]);
    }

    public function deletePost($id) {
        
        $this->pdo->prepare("DELETE FROM likes WHERE post_id = ?")->execute([$id]);
        
        $this->pdo->prepare("DELETE FROM comments WHERE post_id = ?")->execute([$id]);
        
        $this->pdo->prepare("DELETE FROM reports WHERE post_id = ?")->execute([$id]);
        
        $stmt = $this->pdo->prepare("DELETE FROM posts WHERE id = ?");
        $stmt->execute([$id]);
    }

    
    public function updatePost($id, $title, $content) {
        $stmt = $this->pdo->prepare("UPDATE posts SET title = ?, content = ? WHERE id = ?");
        return $stmt->execute([$title, $content, $id]);
    }
    
    
    
    public function getComments($postId) {
        $stmt = $this->pdo->prepare("SELECT comments.*, users.pseudo FROM comments JOIN users ON comments.user_id = users.id WHERE post_id = ? ORDER BY created_at ASC");
        $stmt->execute([$postId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addComment($postId, $userId, $content) {
        $stmt = $this->pdo->prepare("INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)");
        $stmt->execute([$postId, $userId, $content]);
    }

    public function deleteComment($id) {
        $stmt = $this->pdo->prepare("DELETE FROM comments WHERE id = ?");
        $stmt->execute([$id]);
    }
    
    
    public function getCommentById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM comments WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    
    public function updateComment($id, $content) {
        
        $stmt = $this->pdo->prepare("UPDATE comments SET content = ? WHERE id = ?"); 
        return $stmt->execute([$content, $id]);
    }

    

    public function addReport($postId, $userId, $reason) {
        $stmt = $this->pdo->prepare("INSERT INTO reports (post_id, reporter_id, reason) VALUES (?, ?, ?)");
        $stmt->execute([$postId, $userId, $reason]);
    }

    public function getAllReports() {
    // REQUÊTE SQL NETTOYÉE ET CORRIGÉE
    $sql = "SELECT r.*, p.title AS post_title, u.pseudo AS reporter_pseudo
            FROM reports r 
            LEFT JOIN posts p ON r.post_id = p.id 
            LEFT JOIN users u ON r.reporter_id = u.id 
            ORDER BY r.reported_at DESC";
            
    // Assurez-vous que l'objet PDO est bien $this->pdo ou $this->db selon votre classe
    return $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
}


    public function deleteReport($id) {
        $stmt = $this->pdo->prepare("DELETE FROM reports WHERE id = ?");
        $stmt->execute([$id]);
    }
    

    public function hasUserLiked($postId, $userId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$postId, $userId]);
        return $stmt->fetchColumn() > 0;
    }

    private function addLikeRecord($postId, $userId) {
        $stmt = $this->pdo->prepare("INSERT INTO likes (post_id, user_id) VALUES (?, ?)");
        return $stmt->execute([$postId, $userId]);
    }

    private function removeLikeRecord($postId, $userId) {
        $stmt = $this->pdo->prepare("DELETE FROM likes WHERE post_id = ? AND user_id = ?");
        return $stmt->execute([$postId, $userId]);
    }
    
    public function updateLike($postId, $userId, $action = 'add') {
        
        if ($action == 'add') {
            if ($this->hasUserLiked($postId, $userId)) {
                return false; 
            }
            
            $this->addLikeRecord($postId, $userId);
            $sql = "UPDATE posts SET likes_count = likes_count + 1 WHERE id = :id";
            
        } else { 
            $this->removeLikeRecord($postId, $userId);
            $sql = "UPDATE posts SET likes_count = likes_count - 1 WHERE id = :id AND likes_count > 0";
        }
        
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $postId]);
    }
}