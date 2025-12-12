<?php
session_start();


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    $_SESSION['user_id'] = 1; 
    $_SESSION['pseudo'] = 'karim';
    $_SESSION['role'] = 'user'; 
}

require_once 'controllers/ForumController.php';
require_once 'controllers/AdminController.php';

$action = $_GET['action'] ?? 'home';

switch($action) {
    case 'home':
        require 'views/front/home.php';
        break;
    
    case 'forum':
        (new ForumController())->index();
        break;

    case 'likePost':
        if (isset($_GET['id']) && isset($_GET['status'])) {
            $postId = (int)$_GET['id'];
            $status = $_GET['status'];
            
            (new ForumController())->likePost($postId, $status);
        }
        break;

    case 'detail':
        if(isset($_GET['id']) && $_GET['id'] > 0) {
            (new ForumController())->show($_GET['id']);
        }
        break;

    case 'createPost':
        (new ForumController())->create();
        break;

    case 'storePost':
        (new ForumController())->store();
        break;

    case 'addComment':
        if(isset($_GET['id'])) (new ForumController())->addComment($_GET['id']);
        break;

    case 'deleteComment':
        if(isset($_GET['id']) && isset($_GET['post_id'])) {
            (new ForumController())->deleteComment($_GET['id'], $_GET['post_id']);
        }
        break;

    case 'deleteMyPost': 
        if(isset($_GET['id']) && $_GET['id'] > 0) {
            (new ForumController())->deletePostByUser($_GET['id']);
        }
        break;
        
    case 'reportPost':
        if(isset($_GET['id'])) (new ForumController())->report($_GET['id']);
        break;

    
    case 'editPost':
        if(isset($_GET['id']) && $_GET['id'] > 0) {
            (new ForumController())->editPost($_GET['id']);
        }
        break;

    case 'updatePost': 
        if(isset($_GET['id']) && $_GET['id'] > 0) {
            (new ForumController())->updatePost($_GET['id']);
        }
        break;
        
    
    
    case 'updateComment': 
        if(isset($_GET['id'])) {
            (new ForumController())->updateComment($_GET['id']);
        }
        break;

    
        
    case 'admin':
        (new AdminController())->dashboard();
        break;

    case 'adminDeletePost':
        if(isset($_GET['id'])) (new AdminController())->deletePost($_GET['id']);
        break;
    
    case 'adminResolveReport':
        if(isset($_GET['id'])) (new AdminController())->resolveReport($_GET['id']);
        break;

    default:
        echo "<h1>404 - Page introuvable</h1>";
}