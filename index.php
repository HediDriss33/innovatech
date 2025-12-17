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


// --- TON AUTOLOADER ---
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

// --- ROUTAGE ---
$entity = $_POST['entity'] ?? $_GET['entity'] ?? 'dashboard';
$action = $_POST['action'] ?? $_GET['action'] ?? 'adminIndex'; 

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
    }

    if (!method_exists($controller, $action)) {
        $action = method_exists($controller, 'adminIndex') ? 'adminIndex' : 'index';
    } 

    $controller->$action();
    
} catch (\Throwable $e) {
    if (ob_get_length() > 0) ob_end_clean(); 
    die("<h1>❌ Erreur Système</h1><p>" . $e->getMessage() . "</p>");
}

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

    public function login() {
        require_once $this->project_root_path . '/views/frontend/login.php';
    }
}