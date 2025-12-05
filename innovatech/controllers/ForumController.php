<?php
require_once 'models/PostManager.php';
require_once 'models/Utility.php';

class ForumController {
    
    private $manager;

    public function __construct() {
        $this->manager = new PostManager();
    }
    
    public function index() {
        $posts = $this->manager->getAllPosts();
        require 'views/front/forum.php';
    }

    public function show($id) {
        $post = $this->manager->getPost($id);
        $comments = $this->manager->getComments($id);
        
        $hasLiked = false;
        if (isset($_SESSION['user_id'])) {
            $hasLiked = $this->manager->hasUserLiked($id, $_SESSION['user_id']);
        }
        
        require 'views/front/post_detail.php';
    }

    public function likePost($postId, $status) {
        if (!isset($_SESSION['user_id'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Non connecté']);
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        $success = $this->manager->updateLike($postId, $userId, $status);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => $success]);
        exit;
    }

    public function create() {
        require 'views/front/create_post.php';
    }

    public function store() {
        if (!empty($_POST['title']) && !empty($_POST['content'])) {
            $content = Utility::censurerMots($_POST['content']);
            $this->manager->createPost($_SESSION['user_id'], $_POST['title'], $content); 
            header('Location: index.php?action=forum');
            exit;
        }
    }

    public function addComment($postId) {
        if (!empty($_POST['content'])) {
            $content = Utility::censurerMots($_POST['content']);
            $this->manager->addComment($postId, $_SESSION['user_id'], $content);
            header('Location: index.php?action=detail&id=' . $postId);
            exit;
        }
    }
    
    public function deleteComment($commentId, $postId) {
        $this->manager->deleteComment($commentId);
        header('Location: index.php?action=detail&id=' . $postId);
        exit;
    }

    public function deletePostByUser($postId) {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=forum'); 
            exit;
        }

        $post = $this->manager->getPost($postId);

        
        if ($post && $post['user_id'] == $_SESSION['user_id']) {
            $this->manager->deletePost($postId);
            header('Location: index.php?action=forum'); 
            exit;
        } else {
            
            echo "<script>alert('Erreur: Vous ne pouvez supprimer que vos propres posts.'); window.location.href='index.php?action=detail&id=$postId';</script>";
            exit;
        }
    }

    public function report($postId) {
        if(!empty($_POST['reason'])) {
            $this->manager->addReport($postId, $_SESSION['user_id'], $_POST['reason']);
            echo "<script>alert('Signalé !'); window.location.href='index.php?action=detail&id=$postId';</script>";
        }
    }
}