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
        $this->project_root_path = dirname(__DIR__); 
        try {
            $this->eventModel = new EventModel($pdo);
            $this->sponsorModel = new SponsorModel($pdo);
            $this->participationModel = new ParticipationModel($pdo);
        } catch (Error $e) {
            error_log("Erreur Fatale à l'initialisation du Modèle : " . $e->getMessage());
            die("Erreur Fatale : Un Modèle (EventModel, SponsorModel, ou ParticipationModel) n'a pas pu être chargé. Vérifiez l'Autoloader et le nommage des fichiers.");
        }
    }
    private function generateRedirectUrl(string $entity, string $action = 'index', array $params = []): string {
        $url = "index.php?entity={$entity}&action={$action}";
        foreach ($params as $key => $value) {
            $url .= "&" . urlencode((string)$key) . "=" . urlencode((string)$value);
        }
        return $url;
    }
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
        $recent_events = $this->eventModel->getRecent(5);
        if (isset($this->participationModel)) {
            $stats['total_participants'] = $this->participationModel->countAllParticipants();
            $recent_registrations = $this->participationModel->getRecent(5); 
        } else {
             error_log("Avertissement: participationModel n'est pas initialisé dans EventController.");
        }
        if (isset($this->sponsorModel)) {
            $stats['total_sponsors'] = $this->sponsorModel->countAllSponsors();
        } else {
             error_log("Avertissement: sponsorModel n'est pas initialisé dans EventController.");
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

    public function index(): void {
        $project_base = '/innova_tech/'; 
        $BASE_URL = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}" . $project_base;

        $events = $this->eventModel->getAll(); 
        
        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;

        extract([
            'events' => $events,
            'status' => $status,
            'message' => $message,
            'BASE_URL' => $BASE_URL
        ]);

        $view_path = $this->project_root_path . '/views/backend/admin/events/index.php';
        if (!file_exists($view_path)) {
             die("ERREUR FATALE: La vue Index Événements est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }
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
        }

        extract([ 
            'event' => $event,
            'BASE_URL' => $BASE_URL
        ]);
        
        $view_path = $this->project_root_path . '/views/backend/admin/events/edit.php';
        if (!file_exists($view_path)) {
             die("ERREUR FATALE: La vue Edit Événement est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }
    public function save(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->generateRedirectUrl('event', 'index'));
            exit;
        }
        $data = [
            'event_id' => filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT),
            'nom' => filter_input(INPUT_POST, 'nom_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS), 
            'description' => filter_input(INPUT_POST, 'description_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS), 
            'date_event' => filter_input(INPUT_POST, 'date_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
            'lieu' => filter_input(INPUT_POST, 'lieu', FILTER_SANITIZE_FULL_SPECIAL_CHARS),
        ];
        if (empty($data['nom']) || empty($data['date_event']) || empty($data['lieu'])) {
            $action = $data['event_id'] ? 'edit' : 'create';
            $params = ['status' => 'error', 'message' => 'Le nom, la date et le lieu sont requis.'];
            if ($data['event_id']) {
                $params['id'] = $data['event_id'];
            }
            header('Location: ' . $this->generateRedirectUrl('event', $action, $params));
            exit;
        }

        $message = '';
        $success = false;
        if (!$data['event_id']) {
            $success = $this->eventModel->create($data);
            $message = $success ? 'Événement créé avec succès.' : 'Erreur critique lors de la création de l\'événement.';
        } else {
            $success = $this->eventModel->update($data);
            $message = $success ? 'Événement mis à jour avec succès.' : 'Erreur lors de la mise à jour de l\'événement.';
        }
        $status = $success ? 'success' : 'error';
        header('Location: ' . $this->generateRedirectUrl('event', 'index', ['status' => $status, 'message' => $message]));
        exit;
    }
}