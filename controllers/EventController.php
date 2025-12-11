<?php
declare(strict_types=1);

class EventController {
    
    private PDO $pdo;
    private EventModel $eventModel;
    private SponsorModel $sponsorModel;
    private ParticipationModel $participationModel; 
    private string $project_root_path; 

    public function __construct(PDO $pdo) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $this->pdo = $pdo;
        // La racine du projet est un niveau au-dessus du dossier 'controllers'
        $this->project_root_path = dirname(__DIR__); 
        
        // Assurez-vous que les classes existent (même si l'autoloader est généralement la solution préférée)
        if (!class_exists('EventModel')) { require_once $this->project_root_path . '/models/EventModel.php'; }
        if (!class_exists('SponsorModel')) { require_once $this->project_root_path . '/models/SponsorModel.php'; }
        if (!class_exists('ParticipationModel')) { require_once $this->project_root_path . '/models/ParticipationModel.php'; }

        try {
            $this->eventModel = new EventModel($pdo);
            $this->sponsorModel = new SponsorModel($pdo);
            $this->participationModel = new ParticipationModel($pdo);
        } catch (Error $e) {
            error_log("Erreur Fatale à l'initialisation du Modèle : " . $e->getMessage());
            die("Erreur Fatale : Un Modèle n'a pas pu être chargé. Vérifiez l'Autoloader.");
        }
    }

    private function generateRedirectUrl(string $entity, string $action = 'index', array $params = []): string {
        $url = "index.php?entity={$entity}&action={$action}";
        foreach ($params as $key => $value) {
            $url .= "&" . urlencode((string)$key) . "=" . urlencode((string)$value);
        }
        return $url;
    }

    //---------------------------------------------------------
    // ADMIN (BACKEND) ACTIONS
    //---------------------------------------------------------

    public function dashboard(): void {
        global $BASE_URL, $BASE_URL_ROOT;
        $stats = [
            'total_events' => 0,
            'total_sponsors' => 0,
            'total_participants' => 0, 
        ];
        $recent_events = [];
        $recent_registrations = [];
        try {
            $stats['total_events'] = $this->eventModel->countAll();
            // UTILISATION DE getEventsWithParticipationCount (LIMIT 5) pour l'APERCU du dashboard
            $recent_events = $this->eventModel->getEventsWithParticipationCount();
            
            if (isset($this->participationModel)) {
                $stats['total_participants'] = $this->participationModel->countAllParticipants();
                $recent_registrations = $this->participationModel->getRecent(5); 
            }
            if (isset($this->sponsorModel)) {
                $stats['total_sponsors'] = $this->sponsorModel->countAllSponsors();
            }
            
        } catch (PDOException $e) {
            error_log("Erreur PDO dans le Dashboard Controller: " . $e->getMessage());
        }
        
        extract([
            'stats' => $stats, 
            'recent_events' => $recent_events, 
            'recent_registrations' => $recent_registrations,
            'BASE_URL' => $BASE_URL,
            'BASE_URL_ROOT' => $BASE_URL_ROOT, 
            'title' => 'Tableau de Bord Administrateur',
        ]);

        $view_path = $this->project_root_path . '/views/backend/admin/dashboard.php';
        
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue Dashboard est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }

    /**
     * Affiche la liste de tous les événements (avec capacité et nombre de participants).
     * CORRECTION: Utilisation de getAllEventsWithParticipationCount().
     */
    public function index(): void {
        // Configuration de la BASE_URL, à remplacer par une variable globale si possible
        $project_base = '/innova_tech/'; 
        $BASE_URL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}" . $project_base;

        // --- CORRECTION CLÉ ICI ---
        // Utilise la nouvelle méthode du Model qui récupère TOUS les événements
        $events = $this->eventModel->getAllEventsWithParticipationCount(); 
        
        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;

        extract([
            'events' => $events,
            'status' => $status,
            'message' => $message,
            'BASE_URL' => $BASE_URL,
            'title' => 'Gestion des Événements'
        ]);

        $view_path = $this->project_root_path . '/views/backend/admin/events/index.php';
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue Index Événements est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }
    
    /**
     * Affiche le formulaire pour créer un nouvel événement.
     */
    public function create(): void {
        $project_base = '/innova_tech/'; 
        $BASE_URL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}" . $project_base;
        
        // Initialise un événement vide pour le formulaire de création
        $event = [
            'event_id' => null, 
            'nom_event' => '', 
            'description_event' => '', 
            'date_event' => date('Y-m-d H:i'), // Date/heure par défaut
            'lieu' => '', 
            'image' => '',
            'max_participants' => 0 // Capacité par défaut à illimitée
        ];

        extract([ 
            'event' => $event,
            'BASE_URL' => $BASE_URL,
            'title' => 'Créer un Événement'
        ]);
        
        // Réutilise la vue 'edit' pour la création
        $view_path = $this->project_root_path . '/views/backend/admin/events/edit.php';
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue de Création (Edit) d'Événement est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }
    
    /**
     * Affiche le formulaire pour modifier un événement existant.
     */
    public function edit(): void {
        $project_base = '/innova_tech/'; 
        $BASE_URL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}" . $project_base;

        $event = null;
        $eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if ($eventId) {
            $event = $this->eventModel->getById($eventId);
            if (!$event) {
                header('Location: ' . $this->generateRedirectUrl('event', 'index', ['status' => 'error', 'message' => 'Événement non trouvé.']));
                exit;
            }
        } else {
             // Rediriger vers la création si aucun ID n'est fourni
             header('Location: ' . $this->generateRedirectUrl('event', 'create'));
             exit;
        }

        extract([ 
            'event' => $event,
            'BASE_URL' => $BASE_URL,
            'title' => 'Modifier l\'Événement'
        ]);
        
        $view_path = $this->project_root_path . '/views/backend/admin/events/edit.php';
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue Edit Événement est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }
    
    /**
     * Traite les soumissions de formulaire (création et mise à jour).
     */
    public function save(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->generateRedirectUrl('event', 'index'));
            exit;
        }

        // Récupération et nettoyage des données POST
        $data = [
            'event_id' => filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT),
            'nom_event' => trim(filter_input(INPUT_POST, 'nom_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS)), 
            'description_event' => trim(filter_input(INPUT_POST, 'description_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS)), 
            'date_event' => trim(filter_input(INPUT_POST, 'date_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS)),
            'lieu' => trim(filter_input(INPUT_POST, 'lieu', FILTER_SANITIZE_FULL_SPECIAL_CHARS)),
            // NOUVEAU : Récupération et validation de la capacité maximale
            'max_participants' => filter_input(INPUT_POST, 'max_participants', FILTER_VALIDATE_INT) ?? 0,
            // 'image' est laissé de côté ici pour simplification, mais devra être géré via $_FILES
            'image' => filter_input(INPUT_POST, 'image', FILTER_SANITIZE_URL) ?? null,
        ];
        
        // --- 1. Validation ---
        $errors = [];
        if (empty($data['nom_event'])) { $errors[] = "Le nom est requis."; }
        if (empty($data['date_event'])) { $errors[] = "La date est requise."; }
        if (empty($data['lieu'])) { $errors[] = "Le lieu est requis."; }
        if ($data['max_participants'] < 0) { $errors[] = "La capacité maximale ne peut pas être négative."; }

        if (!empty($errors)) {
            // Afficher les erreurs (le plus simple est de stocker dans la session pour la redirection)
            $_SESSION['errors'] = $errors;
            $_SESSION['old_post'] = $data;
            
            $action = $data['event_id'] ? 'edit' : 'create';
            $params = ['status' => 'error', 'message' => 'Veuillez corriger les erreurs de validation.'];
            if ($data['event_id']) {
                $params['id'] = $data['event_id'];
            }
            // Ici, vous devrez rediriger vers la vue create/edit avec les données
            header('Location: ' . $this->generateRedirectUrl('event', $action, $params));
            exit;
        }

        // --- 2. Enregistrement / Mise à jour ---
        $message = '';
        $success = false;
        if (!$data['event_id']) {
            // Création
            $success = $this->eventModel->create($data);
            $message = $success ? 'Événement créé avec succès, capacité définie sur ' . $data['max_participants'] . '.' : 'Erreur critique lors de la création de l\'événement.';
        } else {
            // Mise à jour
            $success = $this->eventModel->update($data);
            $message = $success ? 'Événement mis à jour avec succès, capacité mise à jour sur ' . $data['max_participants'] . '.' : 'Erreur lors de la mise à jour de l\'événement.';
        }
        
        // --- 3. Redirection finale ---
        $status = $success ? 'success' : 'error';
        header('Location: ' . $this->generateRedirectUrl('event', 'index', ['status' => $status, 'message' => $message]));
        exit;
    }
    
    /**
     * Supprime un événement.
     */
    public function delete(): void {
        $eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$eventId) {
            header('Location: ' . $this->generateRedirectUrl('event', 'index', ['status' => 'error', 'message' => 'ID d\'événement manquant ou invalide.']));
            exit();
        }

        // VRAI : Il faudrait aussi supprimer les participations liées (ON DELETE CASCADE est préférable en DB)
        
        if ($this->eventModel->delete($eventId)) {
            $message = 'Événement supprimé avec succès.';
            $status = 'success';
        } else {
            $message = 'Échec de la suppression de l\'événement.';
            $status = 'error';
        }

        header("Location: " . $this->generateRedirectUrl('event', 'index', ['status' => $status, 'message' => $message]));
        exit();
    }
}