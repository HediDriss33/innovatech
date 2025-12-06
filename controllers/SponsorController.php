<?php
declare(strict_types=1);
class SponsorController {
    
    private PDO $pdo;
    private SponsorModel $sponsorModel;
    private EventModel $eventModel; 
    private string $project_root_path; 

    public function __construct(PDO $pdo) {
        if (ob_get_length() === 0) {
            ob_start();
        }

        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $this->pdo = $pdo;
        $this->project_root_path = dirname(__DIR__); 
        
        try {
            $this->sponsorModel = new SponsorModel($pdo);
            $this->eventModel = new EventModel($pdo); 
        } catch (Error $e) {
            error_log("Erreur Fatale à l'initialisation du Modèle : " . $e->getMessage());
            die("Erreur Fatale : Un Modèle (SponsorModel ou EventModel) n'a pas pu être chargé. " . $e->getMessage());
        }
    }

    private function generateRedirectUrl(string $entity, string $action = 'index', array $params = []): string {
        global $BASE_URL_ROOT;
        $root = $BASE_URL_ROOT ?? '/';
        $url = $root . "index.php?entity={$entity}&action={$action}";
        foreach ($params as $key => $value) {
            $url .= "&" . urlencode((string)$key) . "=" . urlencode((string)$value);
        }
        return $url;
    }
    private function redirect(string $entity, string $action = 'index', array $params = []): void {
        if (ob_get_length() > 0) {
            ob_end_clean(); 
        }
        $redirectUrl = $this->generateRedirectUrl($entity, $action, $params);
        header('Location: ' . $redirectUrl);
        exit;
    }
    public function index(): void {
        global $BASE_URL, $BASE_URL_ROOT;

        $sponsors = $this->sponsorModel->getAll(); 
        
        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;

        extract([
            'sponsors' => $sponsors,
            'status' => $status,
            'message' => $message,
            'title' => 'Gestion des Sponsors',
            'action' => 'index', 
            'BASE_URL' => $BASE_URL,
            'BASE_URL_ROOT' => $BASE_URL_ROOT,
        ]);

        $view_path = $this->project_root_path . '/views/backend/admin/sponsors/index.php';
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue Index Sponsors est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }
    public function association(): void {
        global $BASE_URL, $BASE_URL_ROOT;
        $selected_event_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        $events = $this->eventModel->getAll(); 
        $all_sponsors = $this->sponsorModel->getAll(); 

        $associated_ids = []; 
        if (is_int($selected_event_id) && $selected_event_id > 0) {
            $associated_ids = $this->sponsorModel->getAssociatedSponsorIds($selected_event_id); 
        }

        $message = $_GET['message'] ?? null;
        $status = $_GET['status'] ?? null;
        
        extract([
            'events' => $events, 
            'all_sponsors' => $all_sponsors, 
            'associated_ids' => $associated_ids, 
            'selected_event_id' => $selected_event_id, 
            'title' => "Associer les Sponsors aux Événements",
            'message' => $message,
            'status' => $status,
            'action' => 'association', 
            'sponsors' => [], 
            'BASE_URL' => $BASE_URL,
            'BASE_URL_ROOT' => $BASE_URL_ROOT,
        ]);
        
        $view_path = $this->project_root_path . '/views/backend/admin/sponsors/index.php';
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue Association Sponsors est introuvable. Chemin vérifié: " . $view_path);
        }
        require $view_path; 
    }

    public function save_association(): void {
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('sponsor', 'index');
            return;
        }
        
        $eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
        $sponsorIds = filter_input(INPUT_POST, 'sponsors', FILTER_SANITIZE_NUMBER_INT, FILTER_REQUIRE_ARRAY) ?? [];
        
        if (!$eventId) {
            $message = urlencode('Erreur: ID événement manquant.');
            $this->redirect('sponsor', 'association', ['status' => 'error', 'message' => $message]);
            return;
        }
        
        $success = true;
        $message = urlencode('Associations mises à jour avec succès.');
        
        try {
            $this->sponsorModel->clearAssociationsByEvent($eventId);
            if (!empty($sponsorIds)) {
                foreach ($sponsorIds as $sponsorId) {
                    $id = (int)$sponsorId;
                    if ($id > 0) {
                        if (!$this->sponsorModel->associateEvent($id, $eventId)) {
                            $success = false;
                            $message = urlencode('Erreur lors de l\'association du sponsor ID ' . $id . '.');
                            break; 
                        }
                    }
                }
            }
        } catch (Exception $e) {
            $success = false;
            $message = urlencode('Erreur critique lors de l\'enregistrement : ' . $e->getMessage());
            error_log("Association Error: " . $e->getMessage());
        }
        
        $status = $success ? 'success' : 'error';
        $this->redirect('sponsor', 'association', ['status' => $status, 'message' => $message, 'id' => $eventId]);
    }
    public function edit(): void {
        global $BASE_URL;

        $sponsor = null;
        $sponsorId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if ($sponsorId) {
            $sponsor = $this->sponsorModel->getById($sponsorId);
            if (!$sponsor) {
                $this->redirect('sponsor', 'index', ['status' => 'error', 'message' => urlencode('Sponsor non trouvé.')]);
                return;
            }
            $title = 'Éditer le Sponsor : ' . htmlspecialchars($sponsor['nom_sponsor']);
        } else {
            $title = 'Ajouter un nouveau Sponsor';
        }

        extract([ 
            'sponsor' => $sponsor,
            'title' => $title,
            'BASE_URL' => $BASE_URL,
            'BASE_URL_ROOT' => $GLOBALS['BASE_URL_ROOT'] ?? '/'
        ]);
        
        $view_path = $this->project_root_path . '/views/backend/admin/sponsors/edit.php';
        if (!file_exists($view_path)) {
             die("ERREUR FATALE: La vue Edit Sponsor est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }
    
    public function save(): void {
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('sponsor', 'index');
            return;
        }

        $data = [
            'sponsor_id' => filter_input(INPUT_POST, 'sponsor_id', FILTER_VALIDATE_INT),
            'nom_sponsor' => filter_input(INPUT_POST, 'nom_sponsor', FILTER_SANITIZE_FULL_SPECIAL_CHARS), 
            'montant_sponsor' => filter_input(INPUT_POST, 'montant_sponsor', FILTER_VALIDATE_FLOAT) ?? 0.0, 
            'site_web' => filter_input(INPUT_POST, 'site_web', FILTER_SANITIZE_URL),
            'contact_email' => filter_input(INPUT_POST, 'contact_email', FILTER_VALIDATE_EMAIL),
        ];

        if (empty($data['nom_sponsor']) || $data['montant_sponsor'] === false) {
            $action = $data['sponsor_id'] ? 'edit' : 'edit';
            $params = ['status' => 'error', 'message' => urlencode('Le nom du sponsor et un montant valide sont requis.')];
            if ($data['sponsor_id']) {
                $params['id'] = $data['sponsor_id'];
            }
            $this->redirect('sponsor', $action, $params);
            return;
        }

        $message = '';
        $success = false;
        
        if (!$data['sponsor_id']) {
            $success = $this->sponsorModel->create($data);
            $message = $success ? 'Sponsor créé avec succès.' : 'Erreur critique lors de la création du sponsor.';
        } else {
            $success = $this->sponsorModel->update($data);
            $message = $success ? 'Sponsor mis à jour avec succès.' : 'Erreur lors de la mise à jour du sponsor.';
        }

        $status = $success ? 'success' : 'error';
        $this->redirect('sponsor', 'index', ['status' => $status, 'message' => urlencode($message)]);
    }
    
    public function delete(): void {
        
        $sponsorId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if (!$sponsorId) {
            $this->redirect('sponsor', 'index', ['status' => 'error', 'message' => urlencode('ID manquant pour la suppression.')]);
            return;
        }

        $success = $this->sponsorModel->delete($sponsorId);
        
        $status = $success ? 'success' : 'error';
        $message = $success ? urlencode('Sponsor supprimé avec succès.') : urlencode('Erreur lors de la suppression du sponsor. (Vérifiez les clés étrangères dans la DB)');
        
        $this->redirect('sponsor', 'index', ['status' => $status, 'message' => $message]);
    }
}