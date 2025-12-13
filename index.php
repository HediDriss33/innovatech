<?php
declare(strict_types=1);
if (ob_get_length() === 0) {
    ob_start();
}
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
    $_SESSION['is_admin'] = true; 
}

$BASE_PATH = __DIR__; 
global $BASE_PATH;
$db_config_path = $BASE_PATH . '/config/db.php';
if (!file_exists($db_config_path)) {
    die("❌ ERREUR FATALE (Fichier Manquant): Le fichier de configuration de base de données est manquant.");
}
require_once $db_config_path; 
global $pdo; 

if (empty($pdo) || !($pdo instanceof \PDO)) {
    die("❌ ERREUR CRITIQUE (Connexion DB): La connexion \$pdo est absente ou invalide.");
}

$BASE_URL_ROOT = "/innova_tech/";
global $BASE_URL_ROOT; 
$BASE_URL = $BASE_URL_ROOT . "views/frontend/"; 
global $BASE_URL;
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
    error_log("Autoload Warning: Classe non trouvée: " . $className);
}); 
$eventModel = class_exists('models\EventModel') ? new \models\EventModel($pdo) : null;
$sponsorModel = class_exists('models\SponsorModel') ? new \models\SponsorModel($pdo) : null;
$participationModel = class_exists('models\ParticipationModel') ? new \models\ParticipationModel($pdo) : null;

if ($eventModel === null || $sponsorModel === null || $participationModel === null) {
    die("❌ ERREUR CRITIQUE: Impossible d'instancier un modèle critique. Vérifiez les 'use' et les constructeurs de vos Modèles.");
}

$entity = $_POST['entity'] ?? $_GET['entity'] ?? 'dashboard';
$action = $_POST['action'] ?? $_GET['action'] ?? 'adminIndex'; // Changé le défaut pour l'admin

$id = $_POST['id'] ?? $_GET['id'] ?? null;
$message = $_POST['message'] ?? $_GET['message'] ?? null;
$error = $_POST['error'] ?? $_GET['error'] ?? null;

try {
        if (strtolower($entity) === 'dashboard') {
        $controllerClass = 'controllers\EventController';
        $action = 'dashboard'; 
    } else {
        $controllerClass = 'controllers\\' . ucfirst(strtolower($entity)) . 'Controller'; 
    }
    
    $project_root_path = $BASE_PATH; 
    $controller = null;
    $fallbackToEvent = false;

    if (!class_exists($controllerClass)) {
        
        $shortControllerClass = ucfirst(strtolower($entity)) . 'Controller';
        
        if (!class_exists($shortControllerClass)) {
            if ($entity !== 'participation' && $entity !== 'sponsor') {
                $fallbackToEvent = true;
                error_log("Routeur INFO: Contrôleur non trouvé pour '{$entity}'. Fallback vers EventController.");
        }else {
            // Si on n'arrive pas à charger ParticipationController, on ne doit pas tomber sur EventController
            http_response_code(500);
            die("ERREUR FATALE: Le contrôleur requis (" . $controllerClass . ") n'a pas pu être chargé. Vérifiez l'orthographe ou le fichier.");
       }
   } else {
       $controllerClass = $shortControllerClass; // Utilise la version sans namespace si trouvée
   }
}
    
    if ($fallbackToEvent) {
        $controllerClass = 'controllers\EventController'; 
        $action = 'index'; 
    }

    if (!class_exists($controllerClass)) {
        throw new \Exception("Le contrôleur par défaut (EventController) n'a pas pu être trouvé. Vérifiez les chemins.");
    }
    
    $controller = new $controllerClass(
        $pdo, 
        $eventModel, 
        $sponsorModel, 
        $participationModel, 
        $project_root_path
    ); 

    if ($controller === null) {
        throw new Exception("Impossible d'initialiser le contrôleur: " . $controllerClass);
    }
    
    if (!method_exists($controller, $action)) {
        $fallbackAction = 'adminIndex'; 
        if (!method_exists($controller, $fallbackAction)) {
             $fallbackAction = 'index';
        }
        
        if (method_exists($controller, $fallbackAction)) {
            $action = $fallbackAction;
        } else {
            http_response_code(404);
            die("<h1>404 Not Found</h1><p>Action non valide: '" . htmlspecialchars($action) . "' dans " . $controllerClass . "</p>");
        }
    } 

    $controller->$action();
    
} catch (\Throwable $e) {
    if (ob_get_length() > 0) {
        ob_end_clean(); 
    }
    http_response_code(500);
    $errorMessage = $e->getMessage();
    $errorFile = $e->getFile();
    $errorLine = $e->getLine();

    error_log("Routeur Fatal Error: " . $errorMessage . " (File: " . $errorFile . ", Line: " . $errorLine . ")");
    echo "<h1>❌ Erreur Système Fatale (500)</h1>";
    echo "<p>Une erreur critique est survenue. Veuillez vérifier les logs ou le message suivant : " . htmlspecialchars($errorMessage) . "</p>";
    echo "<p>Fichier: <code>" . htmlspecialchars($errorFile) . "</code> à la ligne <code>" . htmlspecialchars((string)$errorLine) . "</code></p>";
    echo "<p>Contrôleur tenté: <code>" . htmlspecialchars($controllerClass ?? 'Inconnu') . "</code></p>";
    exit();
}