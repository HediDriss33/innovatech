<?php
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
    die("❌ ERREUR FATALE (Fichier Manquant): Le fichier de configuration de base de données est manquant.");
}
require_once $db_config_path; 
global $pdo; 

if (empty($pdo) || !($pdo instanceof PDO)) {
    die("❌ ERREUR CRITIQUE (Connexion DB): La connexion \$pdo est absente ou invalide.");
}

$BASE_URL_ROOT = "/innova_tech/";
$BASE_URL = $BASE_URL_ROOT . "views/frontend/"; 
global $BASE_URL, $BASE_URL_ROOT; 
spl_autoload_register(function ($className) use ($BASE_PATH) {
    $directories = ['models/', 'controllers/']; 
    
    foreach ($directories as $dir) {
        $path = rtrim($BASE_PATH, '/') . '/' . $dir . $className . '.php'; 
        
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
    error_log("Autoload Warning: Classe non trouvée: " . $className);
    
}); 
$entity = $_GET['entity'] ?? 'sponsor';
$action = $_GET['action'] ?? 'association'; 

try {
    $controllerName = ucfirst(strtolower($entity)) . 'Controller';
    if (!class_exists($controllerName)) {
        $controllerName = 'SponsorController'; 
        $action = 'index'; 
        $entity = 'sponsor';                   
    }

    $controller = new $controllerName($pdo); 
    
    if (!method_exists($controller, $action)) {
        $action = 'index'; 
        if (!method_exists($controller, $action)) {
            throw new Exception("Action non valide: '" . htmlspecialchars($_GET['action'] ?? '') . "' dans " . $controllerName);
        }
    } 

    $controller->$action();
    
} catch (Exception $e) {
    if (ob_get_length() > 0) {
        ob_end_clean(); 
    }
    http_response_code(500);
    error_log("Routeur Fatal Error: " . $e->getMessage());
    echo "<h1>❌ Erreur Système Fatale</h1>";
    echo "<p>Une erreur critique est survenue : " . htmlspecialchars($e->getMessage()) . "</p>";
    exit();
} 