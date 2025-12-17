<?php
// On définit la racine du projet par rapport à ce fichier
$project_root = dirname(__DIR__);

require_once $project_root . '/models/PostManager.php';
require_once $project_root . '/models/Utility.php';
require_once $project_root . '/models/AIService.php'; // On inclut le service IA

class ForumController {
    
    private $manager;
    private $root;

    public function __construct() {
        global $pdo; 
        // Initialisation du manager avec l'instance PDO
        $this->manager = new PostManager($pdo);
        $this->root = dirname(__DIR__); 
    }
    
    public function index() {
        $posts = $this->manager->getAllPosts();
        require $this->root . '/views/frontend/forum.php';
    }

    public function show($id) {
        $post = $this->manager->getPost((int)$id);
        
        if (!$post) {
            header('Location: index.php?entity=forum&action=index');
            exit;
        }

        $comments = $this->manager->getComments((int)$id);
        $userId = $_SESSION['id_utilisateur'] ?? null;
        
        $hasLiked = false;
        if ($userId) {
            $hasLiked = $this->manager->hasUserLiked((int)$id, (int)$userId);
        }
        
        require $this->root . '/views/frontend/post_detail.php';
    }

    // --- RÉSUMÉ AVEC IA (AJAX) ---
    public function summarizePost() {
        $postId = $_GET['id'] ?? null;
        header('Content-Type: application/json');

        if (!$postId) {
            echo json_encode(['status' => 'error', 'message' => 'ID du post manquant.']);
            exit;
        }

        // 1. Récupérer le contenu du post et les commentaires
        $post = $this->manager->getPost((int)$postId);
        $comments = $this->manager->getComments((int)$postId);

        if ($post) {
            // 2. Appeler le service AIService
            $aiService = new AIService();
            $summary = $aiService->generateSummary(
                $post['title'], 
                $post['content'], 
                $comments
            );

            // 3. Envoyer la réponse au JS (doit contenir 'status' et 'summary')
            echo json_encode([
                'status' => 'success', 
                'summary' => $summary
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Post introuvable.']);
        }
        exit;
    }

    // --- CRÉATION ---
    public function createPost() { 
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!empty($_POST['title']) && !empty($_POST['content'])) {
                $userId = $_SESSION['id_utilisateur'] ?? null;

                if ($userId) {
                    $title = htmlspecialchars($_POST['title']);
                    $content = Utility::censurerMots(htmlspecialchars($_POST['content']));
                    $this->manager->createPost((int)$userId, $title, $content); 
                    header('Location: index.php?entity=forum&action=index');
                    exit;
                }
            }
        }
        require $this->root . '/views/frontend/create_post.php';
    }

    // --- MODIFICATION ---
    public function editPost($id) {
        $post = $this->manager->getPost((int)$id);
        $userId = $_SESSION['id_utilisateur'] ?? null;
        $post_uid = $post['id_utilisateur'] ?? $post['user_id'] ?? null;

        if ($post && $userId && $post_uid == $userId) {
            require $this->root . '/views/frontend/edit_post.php';
        } else {
            header('Location: index.php?entity=forum&action=show&id=' . $id);
            exit;
        }
    }

    public function updatePost($id) {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $post = $this->manager->getPost((int)$id);
            $userId = $_SESSION['id_utilisateur'] ?? null;
            $post_uid = $post['id_utilisateur'] ?? $post['user_id'] ?? null;

            if ($post && $userId && $post_uid == $userId) {
                $title = htmlspecialchars($_POST['title']);
                $content = Utility::censurerMots(htmlspecialchars($_POST['content']));
                $this->manager->updatePost((int)$id, $title, $content);
                header('Location: index.php?entity=forum&action=show&id=' . $id);
                exit;
            }
        }
    }

    // --- SUPPRESSION POST ---
    public function deleteMyPost($id) {
        $post = $this->manager->getPost((int)$id);
        $userId = $_SESSION['id_utilisateur'] ?? null;
        $userRole = $_SESSION['role'] ?? 'user';
        $post_uid = $post['id_utilisateur'] ?? $post['user_id'] ?? null;

        if ($post && $userId) {
            if ($post_uid == $userId || $userRole === 'admin') {
                $this->manager->deletePost((int)$id);
                header('Location: index.php?entity=forum&action=index');
                exit;
            }
        }
        header('Location: index.php?entity=forum&action=show&id=' . $id);
        exit;
    }

    // --- COMMENTAIRES ---
    public function addComment($postId) {
        $userId = $_SESSION['id_utilisateur'] ?? null;
        if (!empty($_POST['content']) && $userId) {
            $content = Utility::censurerMots(htmlspecialchars($_POST['content']));
            $this->manager->addComment((int)$postId, (int)$userId, $content);
            header('Location: index.php?entity=forum&action=show&id=' . $postId);
            exit;
        }
    }

    public function deleteComment($id) {
        $comment = $this->manager->getCommentById((int)$id);
        $current_user_id = $_SESSION['id_utilisateur'] ?? $_SESSION['user_id'] ?? null;
        $is_admin = (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

        if ($comment && ($is_admin || $comment['user_id'] == $current_user_id)) {
            $this->manager->deleteComment((int)$id);
        }

        $post_id = $_GET['post_id'] ?? ($comment['post_id'] ?? null);
        header("Location: index.php?entity=forum&action=show&id=" . $post_id);
        exit;
    }

    // --- LIKE (AJAX) ---
    public function likePost() {
        $postId = $_GET['id'] ?? null;
        $status = $_GET['status'] ?? 'like';
        $userId = $_SESSION['id_utilisateur'] ?? null;

        header('Content-Type: application/json');

        if (!$userId || !$postId) {
            echo json_encode(['success' => false, 'message' => 'Veuillez vous connecter']);
            exit;
        }

        $this->manager->updateLike((int)$postId, (int)$userId, $status);
        $post = $this->manager->getPost((int)$postId);

        echo json_encode([
            'success' => true, 
            'likes' => $post['likes_count'] ?? 0
        ]);
        exit;
    }
    public function reportPost($id) {
    // Logique pour enregistrer le signalement en BDD (ex: table 'reports')
    // Pour l'instant, on fait juste une redirection avec un message
    
    // Après le signalement, on reste sur la page du post au lieu de l'accueil
    header("Location: index.php?entity=forum&action=show&id=" . $id . "&reported=1");
    exit;
}
}