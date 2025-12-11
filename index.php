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

// --- Autoloading ---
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
$entity = $_POST['entity']
        ?? $_GET['entity']
        ?? 'event';

$action = $_POST['action']
        ?? $_GET['action']
        ?? 'dashboard';

$id = $_POST['id']
     ?? $_GET['id']
     ?? null;

$message = $_POST['message']
         ?? $_GET['message']
         ?? null;

$error = $_POST['error']
       ?? $_GET['error']
       ?? null;


try {
    $controllerName = ucfirst(strtolower($entity)) . 'Controller';
    
    // --- Gestion de la classe manquante ---
    if (!class_exists($controllerName)) {
        $controllerName = 'EventController'; 
        $action = 'dashboard'; 
        $entity = 'event';           
    }
    
    $controller = null;
    $project_root_path = $BASE_PATH; 

    // --- LOGIQUE D'INJECTION DE DÉPENDANCES MISE À JOUR (C'EST LA CLÉ) ---
    if ($controllerName === 'SponsorController') {
        // Le SponsorController a des dépendances spécifiques (SponsorModel, EventModel)
        
        // 1. Instancier les Modèles
        // Si ces classes n'existent pas ou n'acceptent pas $pdo, cela pourrait générer d'autres erreurs.
        $sponsorModel = new SponsorModel($pdo);
        $eventModel = new EventModel($pdo);
        
        // 2. Instancier le Contrôleur en passant les Modèles et le chemin
        $controller = new SponsorController($sponsorModel, $eventModel, $project_root_path);
        
    } else {
        // Pour tous les autres contrôleurs, nous supposons qu'ils acceptent $pdo et $project_root_path.
        // Si ce n'est pas le cas pour un autre contrôleur, vous aurez besoin d'un 'case' spécifique.
        if (method_exists($controllerName, '__construct')) {
            // Utilisation de la Réflexion pour déterminer les arguments
            $reflectionMethod = new ReflectionMethod($controllerName, '__construct');
            $params = $reflectionMethod->getParameters();
            $args = [];

            // Simple Logic: Si le constructeur prend 2 arguments (pdo, path), on les passe.
            if (count($params) >= 2 && $params[0]->getName() === 'pdo') {
                 $args = [$pdo, $project_root_path]; 
            } elseif (count($params) === 1 && $params[0]->getName() === 'pdo') {
                 $args = [$pdo];
            }
            
            // Instanciation dynamique
            $controller = new $controllerName(...$args);

        } else {
             // Constructeur par défaut sans arguments
             $controller = new $controllerName();
        }
    }
    // --- FIN LOGIQUE D'INJECTION ---

    if ($controller === null) {
        throw new Exception("Impossible d'initialiser le contrôleur: " . $controllerName);
    }
    
    // Test de l'action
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