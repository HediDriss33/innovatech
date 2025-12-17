<?php
declare(strict_types=1);

if (ob_get_length() === 0) {
    ob_start();
}
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$BASE_PATH = __DIR__; 
global $BASE_PATH;
$db_config_path = $BASE_PATH . '/config/db.php';

if (!file_exists($db_config_path)) {
    die("❌ ERREUR FATALE : Fichier de configuration de base de données manquant.");
}
require_once $db_config_path; 
global $pdo; 
$BASE_URL = "/innova_tech/";

<<<<<<< HEAD

// --- TON AUTOLOADER ---
=======
// --- SECTION FORUM (TON AJOUT) ---
// On intercepte l'entité 'forum' avant que le reste du système ne se lance
$entity = $_POST['entity'] ?? $_GET['entity'] ?? 'dashboard';
$action = $_POST['action'] ?? $_GET['action'] ?? 'index';

if (strtolower($entity) === 'forum') {
    require_once 'controllers/ForumController.php';
    $forumController = new ForumController();
    
    if (method_exists($forumController, $action)) {
        // Liste des actions nécessitant un ID en paramètre
        $with_id = ['show', 'summarizePost', 'addComment', 'deleteComment', 'editPost', 'updatePost', 'reportPost', 'likePost'];
        
        // On récupère l'ID qu'il vienne de l'URL (GET) ou d'un formulaire/AJAX (POST)
        $id = $_GET['id'] ?? $_POST['id'] ?? null;

        if (in_array($action, $with_id) && $id !== null) {
            // Cas spécial pour likePost qui attend 2 arguments
            if ($action === 'likePost') {
                $status = $_GET['status'] ?? $_POST['status'] ?? null;
                $forumController->likePost((int)$id, $status);
            } else {
                $forumController->$action($id);
            }
        } else {
            $forumController->$action();
        }
        exit(); // Arrêt impératif pour ne pas charger le code des collègues
    }
}
// ---------------------------------

// --- AUTOLOADER DES COLLÈGUES ---
>>>>>>> e1e44d3 (Integration Forum)
spl_autoload_register(function ($className) use ($BASE_PATH) {
    $file = str_replace('\\', DIRECTORY_SEPARATOR, $className) . '.php';
    $path = $BASE_PATH . DIRECTORY_SEPARATOR . $file; 
    
    if (file_exists($path)) {
        require_once $path;
        return;
    }
    $parts = explode('\\', $className);
    $simpleClassName = end($parts);
    
    $directories = ['models/', 'controllers/']; 
    foreach ($directories as $dir) {
        $fallbackPath = $BASE_PATH . '/' . $dir . $simpleClassName . '.php';
        if (file_exists($fallbackPath)) {
            require_once $fallbackPath;
            return;
        }
    }
}); 

// --- INSTANCIATION DES MODÈLES ---
$eventModel = class_exists('models\EventModel') ? new \models\EventModel($pdo) : null;
$sponsorModel = class_exists('models\SponsorModel') ? new \models\SponsorModel($pdo) : null;
$participationModel = class_exists('models\ParticipationModel') ? new \models\ParticipationModel($pdo) : null;

<<<<<<< HEAD
// --- ROUTAGE ---
$entity = $_POST['entity'] ?? $_GET['entity'] ?? 'dashboard';
$action = $_POST['action'] ?? $_GET['action'] ?? 'adminIndex'; 

=======
>>>>>>> e1e44d3 (Integration Forum)
try {
    if (strtolower($entity) === 'dashboard') {
        $controllerClass = 'controllers\EventController';
        $action = 'dashboard'; 
    } elseif (strtolower($entity) === 'utilisateur') {
        $controllerClass = 'controllers\UtilisateurC';
    } else {
        $controllerClass = 'controllers\\' . ucfirst(strtolower($entity)) . 'Controller'; 
    }
    
    $fallbackToEvent = false;
<<<<<<< HEAD

=======
>>>>>>> e1e44d3 (Integration Forum)
    if (!class_exists($controllerClass)) {
        $shortControllerClass = ucfirst(strtolower($entity)) . 'Controller';
        if (!class_exists($shortControllerClass)) {
            if (!in_array($entity, ['participation', 'sponsor', 'utilisateur'])) {
                $fallbackToEvent = true;
            } else {
                die("ERREUR FATALE: Le contrôleur $controllerClass est introuvable.");
            }
        } else {
            $controllerClass = $shortControllerClass; 
        }
    }
    
    if ($fallbackToEvent) {
        $controllerClass = 'controllers\EventController'; 
        $action = 'index'; 
    }

<<<<<<< HEAD
    // --- RÉSOLUTION DE L'ERREUR D'ARGUMENTS ---
    // Si c'est UtilisateurC, on passe uniquement PDO et le PATH
    if ($controllerClass === 'controllers\UtilisateurC' || $controllerClass === 'UtilisateurC') {
        $controller = new $controllerClass($pdo, $BASE_PATH);
    } else {
        // Pour EventController, on passe PDO, puis le PATH, puis les modèles si besoin
        // NOTE: Vérifie l'ordre dans controllers/EventController.php
        $controller = new $controllerClass(
            $pdo, 
            $BASE_PATH, // Argument #2: String (project_root_path)
            $eventModel, 
            $sponsorModel, 
            $participationModel
        ); 
=======
    if ($controllerClass === 'controllers\UtilisateurC' || $controllerClass === 'UtilisateurC') {
        $controller = new $controllerClass($pdo, $BASE_PATH);
    } else {
        // Note: L'ordre des arguments doit correspondre au constructeur des collègues
        $controller = new $controllerClass($pdo, $BASE_PATH, $eventModel, $sponsorModel, $participationModel); 
>>>>>>> e1e44d3 (Integration Forum)
    }

    if (!method_exists($controller, $action)) {
        $action = method_exists($controller, 'adminIndex') ? 'adminIndex' : 'index';
    } 

    $controller->$action();
    
} catch (\Throwable $e) {
    if (ob_get_length() > 0) ob_end_clean(); 
    die("<h1>❌ Erreur Système</h1><p>" . $e->getMessage() . "</p>");
}

<<<<<<< HEAD
// --- CLASSE UTILISATEURC ---
class UtilisateurC {
    private \PDO $pdo;
    private string $project_root_path;

    public function __construct(\PDO $pdo, string $project_root_path) {
        $this->pdo = $pdo;
        $this->project_root_path = $project_root_path;
        if (session_status() == PHP_SESSION_NONE) session_start();
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?entity=utilisateur&action=login');
        exit();
    }

=======
// --- CLASSE UTILISATEURC (Intégrée) ---
class UtilisateurC {
    private \PDO $pdo;
    private string $project_root_path;
    public function __construct(\PDO $pdo, string $project_root_path) {
        $this->pdo = $pdo;
        $this->project_root_path = $project_root_path;
    }
>>>>>>> e1e44d3 (Integration Forum)
    public function login() {
        require_once $this->project_root_path . '/views/frontend/login.php';
    }
}