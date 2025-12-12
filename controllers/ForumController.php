<?php
require_once 'models/PostManager.php';
require_once 'models/Utility.php';

class ForumController {
    
    private $manager;

    public function __construct() {
        // Initialisation du manager pour l'accès à la base de données
        $this->manager = new PostManager();
    }
    
    public function index() {
        // Affiche la liste des posts
        $posts = $this->manager->getAllPosts();
        require 'views/front/forum.php';
    }

    public function show($id) {
        // Affiche le détail d'un post avec ses commentaires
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
            echo json_encode(['status' => 'error', 'message' => 'Non connecté']);
            exit;
        }
        
        $userId = $_SESSION['user_id'];
        
        $success = $this->manager->updateLike($postId, $userId, $status);
        
        // On renvoie le nouveau compteur de likes pour mise à jour AJAX
        $newCount = $this->manager->getPost($postId)['likes_count'];
        
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'newCount' => $newCount]);
        exit;
    }

    public function create() {
        require 'views/front/create_post.php';
    }

    public function store() {
        if (!empty($_POST['title']) && !empty($_POST['content'])) {
            // Sécurité et censure
            $title = htmlspecialchars($_POST['title']);
            $content = Utility::censurerMots(htmlspecialchars($_POST['content']));
            
            $this->manager->createPost($_SESSION['user_id'], $title, $content); 
            header('Location: index.php?action=forum');
            exit;
        }
    }

    public function addComment($postId) {
        if (!empty($_POST['content'])) {
            // Sécurité et censure
            $content = Utility::censurerMots(htmlspecialchars($_POST['content']));
            
            $this->manager->addComment($postId, $_SESSION['user_id'], $content);
            header('Location: index.php?action=detail&id=' . $postId);
            exit;
        }
    }
    
    public function deleteComment($commentId, $postId) {
        // NOTE: Une vérification des droits (Auteur ou Admin) devrait être ajoutée ici pour la sécurité!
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

        // Seul l'auteur peut supprimer son post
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
            $reason = htmlspecialchars($_POST['reason']);
            $this->manager->addReport($postId, $_SESSION['user_id'], $reason);
            echo "<script>alert('Post signalé !'); window.location.href='index.php?action=detail&id=$postId';</script>";
        }
    }
    
    // --- MÉTHODES D'ÉDITION DE POST ---
    
    public function editPost($postId) {
        $post = $this->manager->getPost($postId);

        // Vérification des droits (Seul l'auteur du post peut éditer)
        if (!$post || $post['user_id'] != ($_SESSION['user_id'] ?? null)) {
            header('Location: index.php?action=forum&error=unauthorized_post_edit');
            exit;
        }

        require 'views/front/edit_post.php';
    }

    public function updatePost($postId) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post = $this->manager->getPost($postId);

            // Double vérification des droits
            if (!$post || $post['user_id'] != ($_SESSION['user_id'] ?? null)) {
                header('Location: index.php?action=forum&error=unauthorized_post_update');
                exit;
            }

            $title = htmlspecialchars($_POST['title']);
            $content = Utility::censurerMots(htmlspecialchars($_POST['content']));
            
            if ($this->manager->updatePost($postId, $title, $content)) {
                header("Location: index.php?action=detail&id=$postId&success=updated");
                exit;
            } else {
                header("Location: index.php?action=editPost&id=$postId&error=updatefailed");
                exit;
            }
        }
    }

    // --- MÉTHODE D'ÉDITION DE COMMENTAIRE (via AJAX) ---
    
    public function updateComment($commentId) {
        
        $comment = $this->manager->getCommentById($commentId);

        // VÉRIFICATION CRUCIALE : Seul l'auteur peut éditer ce commentaire (on ignore l'Admin)
        if (!isset($_SESSION['user_id']) || !$comment || $comment['user_id'] != $_SESSION['user_id']) {
             header('Content-Type: application/json');
             echo json_encode(['status' => 'error', 'message' => 'Non autorisé : Seul l\'auteur peut éditer ce commentaire.']);
             exit;
        }

        $content = $_POST['content'] ?? '';
        $content = htmlspecialchars($content);
        
        if (empty(trim($content))) {
             header('Content-Type: application/json');
             echo json_encode(['status' => 'error', 'message' => 'Le commentaire ne peut pas être vide.']);
             exit;
        }

        $censoredContent = Utility::censurerMots($content); 

        if ($this->manager->updateComment($commentId, $censoredContent)) {
             header('Content-Type: application/json');
             // On renvoie le contenu original (non censuré) pour l'affichage, il sera géré par JS
             echo json_encode(['status' => 'success', 'newContent' => nl2br($content)]);
             exit;
        }
         header('Content-Type: application/json');
         echo json_encode(['status' => 'error', 'message' => 'Échec de la mise à jour.']);
         exit;
    }
}