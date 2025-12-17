<?php
declare(strict_types=1);
namespace controllers;

use \PDO; 
use models\EventModel; 
use models\SponsorModel; 
use models\ParticipationModel; 

class EventController {
    
    private \PDO $pdo;
    private EventModel $eventModel;
    private SponsorModel $sponsorModel;
    private ParticipationModel $participationModel; 
    private string $project_root_path; 
    
    public function __construct(PDO $pdo, string $project_root_path) {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->pdo = $pdo;
        $this->project_root_path = $project_root_path;
        $this->eventModel = new \models\EventModel($pdo);
        $this->sponsorModel = new \models\SponsorModel($pdo);
        $this->participationModel = new \models\ParticipationModel($pdo);
    }

    private function generateRedirectUrl(string $entity, string $action = 'index', array $params = []): string {
        $url = "index.php?entity={$entity}&action={$action}";
        foreach ($params as $key => $value) {
            $url .= "&" . urlencode((string)$key) . "=" . urlencode((string)$value);
        }
        return $url;
    }

    public function list(): void {
        global $BASE_URL_ROOT; 
        $filters = [
            'keyword' => trim($_GET['keyword'] ?? ''),
            'category' => $_GET['category'] ?? '',
            'price_range' => $_GET['price_range'] ?? '',
            'date_min' => $_GET['date_min'] ?? '',
            'date_max' => $_GET['date_max'] ?? '',
        ];
        $userId = $_SESSION['id'] ?? null; 
        
        $events = $this->eventModel->getAllEvents($filters)?: [];
        $sponsors = $this->sponsorModel->getAllSponsors() ?? [];
        $available_categories = $this->eventModel->getDistinctCategories() ?? []; 
        foreach ($events as &$event) { 
            $eventId = (int)($event['event_id'] ?? 0);
            $capacity = (int)($event['max_participants'] ?? 0); 
            $approvedParticipants = $this->participationModel->countApprovedByEventId($eventId);
            $approvedParticipants = $this->participationModel->countApprovedByEventId($eventId); 
            $event['places_restantes'] = ($capacity > 0) ? max(0, $capacity - $approvedParticipants) : -1;
            $event['participants_approuves'] = $approvedParticipants; 
            if ($capacity > 0) {
                $placesRestantes = max(0, $capacity - $approvedParticipants); 
            } else {
                $placesRestantes = -1;
            }
            $event['places_restantes'] = $placesRestantes;
            $event['participants_approuves'] = $approvedParticipants;
        }
        unset($event); 

        // 5. Variables pour la vue
        $ROOT_PATH_INCLUDE = $this->project_root_path; 
        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;
        $title = 'Liste des Événements et Participation';

        // 6. Gestion du chemin de la vue
        $view_path = $this->project_root_path 
            . DIRECTORY_SEPARATOR . 'views' 
            . DIRECTORY_SEPARATOR . 'frontend' 
            . DIRECTORY_SEPARATOR . 'user' 
            . DIRECTORY_SEPARATOR . 'participate.php';

        if (!file_exists($view_path)) {
            throw new \Exception("La vue est introuvable au chemin : " . $view_path);
        }
        
        extract([
            'events' => $events, 
            'sponsors' => $sponsors,
            'available_categories' => $available_categories,
            'status' => $status,
            'message' => $message,
            'BASE_URL_ROOT' => $BASE_URL_ROOT,
            'current_filters' => $filters,
            'title' => 'Liste des Événements et Participation',
        ]);
        
        $view_path = $this->project_root_path . '/views/frontend/user/participate.php';
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue de participation est introuvable. Chemin: " . $view_path);
        }

        require_once $view_path;
    }
    public function dashboard(): void {
        global $BASE_URL, $BASE_URL_ROOT;
        $stats = [
            'total_events' => 0,
            'total_sponsors' => 0,
            'total_participations' => 0, 
            'pending_registrations' => 0,
        ];
        $recent_events = [];
        $recent_registrations = [];

        
        try {
            $stats['total_events'] = $this->eventModel->countAllEvents() ?? 0;
            $stats['total_sponsors'] = $this->sponsorModel->countAllSponsors() ?? 0;
            $stats['total_participations'] = $this->participationModel->countAllParticipants() ?? 0;
            $stats['pending_registrations'] = $this->participationModel->countPendingParticipations() ?? 0; 
            $recent_events = $this->eventModel->getRecent(5) ?? []; 
            $recent_registrations = $this->participationModel->getRecent(5) ?? []; 
            
        } catch (\PDOException $e) {
            error_log("Erreur PDO dans EventController::dashboard: " . $e->getMessage());
        }

        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;

        extract([
            'stats' => $stats, 
            'recent_events' => $recent_events, 
            'recent_registrations' => $recent_registrations,
            'BASE_URL' => $BASE_URL,
            'BASE_URL_ROOT' => $BASE_URL_ROOT, 
            'title' => 'Tableau de Bord Administrateur',
            'status' => $status,
            'message' => $message,
        ]);

        $view_path = $this->project_root_path . '/views/backend/admin/dashboard.php';
        
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue Dashboard est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }

    public function index(): void {
        global $BASE_URL, $BASE_URL_ROOT;
        $ROOT_PATH_INCLUDE = $this->project_root_path;
        $events = $this->eventModel->getAllEventsWithParticipationCount(); 
        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;

        extract([
            'events' => $events,
            'status' => $status,
            'message' => $message,
            'BASE_URL' => $BASE_URL,
            'BASE_URL_ROOT' => $BASE_URL_ROOT, 
            'title' => 'Gestion des Événements'
        ]);

        $view_path = $this->project_root_path . DIRECTORY_SEPARATOR . 'views' . DIRECTORY_SEPARATOR . 'backend' . DIRECTORY_SEPARATOR . 'admin' . DIRECTORY_SEPARATOR . 'events' . DIRECTORY_SEPARATOR . 'index.php';        if (!file_exists($view_path)) {
            if (file_exists($view_path)) {
                require_once $view_path;
            } else {
                die("La vue Admin Events est introuvable.");
            }
        }
    }

    public function create(): void {
        global $BASE_URL, $BASE_URL_ROOT;

        $event = $_SESSION['old_post'] ?? [
            'event_id' => null, 
            'nom_event' => '', 
            'description_event' => '', 
            'date_event' => date('Y-m-d H:i'), 
            'lieu' => '', 
            'image_path' => '', 
            'max_participants' => 0,
            'category' => 'Général',
            'price' => 0.0,
        ];
        
        unset($_SESSION['old_post']);
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);

        extract([ 
            'event' => $event,
            'errors' => $errors,
            'BASE_URL' => $BASE_URL,
            'BASE_URL_ROOT' => $BASE_URL_ROOT,
            'title' => 'Créer un Événement'
        ]);
        
        $view_path = $this->project_root_path . '/views/backend/admin/events/edit.php';
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue de Création (Edit) d'Événement est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }
    

    public function edit(): void {
        global $BASE_URL, $BASE_URL_ROOT;

        $eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $event = null;
        
        $post_data = $_SESSION['old_post'] ?? null;
        unset($_SESSION['old_post']);
        $errors = $_SESSION['errors'] ?? [];
        unset($_SESSION['errors']);
        
        if ($eventId) {
            $event = $this->eventModel->getById($eventId);
            if (!$event) {
                header('Location: ' . $this->generateRedirectUrl('event', 'index', ['status' => 'error', 'message' => 'Événement non trouvé.']));
                exit;
            }
            if ($post_data !== null) {
                $event = array_merge($event, $post_data);
            }
        } else {
            header('Location: ' . $this->generateRedirectUrl('event', 'create'));
            exit;
        }

        extract([ 
            'event' => $event,
            'errors' => $errors,
            'BASE_URL' => $BASE_URL,
            'BASE_URL_ROOT' => $BASE_URL_ROOT,
            'title' => 'Modifier l\'Événement'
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
            'nom_event' => trim(filter_input(INPUT_POST, 'nom_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? ''), 
            'description_event' => trim(filter_input(INPUT_POST, 'description_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? ''), 
            'date_event' => trim(filter_input(INPUT_POST, 'date_event', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? ''),
            'lieu' => trim(filter_input(INPUT_POST, 'lieu', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? ''),
            'max_participants' => filter_input(INPUT_POST, 'max_participants', FILTER_VALIDATE_INT) ?? 0,
            'image_path' => filter_input(INPUT_POST, 'image_path', FILTER_SANITIZE_URL) ?? null, 
            'category' => trim(filter_input(INPUT_POST, 'category', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? '') ?? 'Général', 
            'price' => filter_input(INPUT_POST, 'price', FILTER_VALIDATE_FLOAT) ?? 0.0,
        ];
        
        $errors = [];
        if (empty($data['nom_event'])) { $errors[] = "Le nom est requis."; }
        if (empty($data['date_event'])) { $errors[] = "La date est requise."; }
        if (empty($data['lieu'])) { $errors[] = "Le lieu est requis."; }
        if ($data['max_participants'] < 0) { $errors[] = "La capacité maximale ne peut pas être négative."; }

        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_post'] = $data;
            
            $action = $data['event_id'] ? 'edit' : 'create';
            $params = ['status' => 'error', 'message' => 'Veuillez corriger les erreurs de validation.'];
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

    public function delete(): void {
        $eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$eventId) {
            header('Location: ' . $this->generateRedirectUrl('event', 'index', ['status' => 'error', 'message' => 'ID d\'événement manquant ou invalide.']));
            exit();
        }
        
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