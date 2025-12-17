<?php
declare(strict_types=1);
use models\SponsorModel;
use models\EventModel;
use models\ParticipationModel;
use models\Utilisateur; 
class SponsorController {
    
    private \PDO $db; 
    private SponsorModel $sponsorModel;
    private EventModel $eventModel;
    private Utilisateur $utilisateurModel;
    private string $project_root_path;

    public function __construct(
        \PDO $db,
        EventModel $eventModel, 
        SponsorModel $sponsorModel, 
        ParticipationModel $participationModel,
        string $project_root_path 
    ) {
        $this->db = $db;
        $this->sponsorModel = $sponsorModel;
        $this->eventModel = $eventModel;
        $this->utilisateurModel = $utilisateurModel;
        $this->project_root_path = $project_root_path;
        
    }
    private function checkAdminAccess(): void {
        global $BASE_URL_ROOT;
        if (!isset($_SESSION['id'])) {
            // Pas connecté -> redirection vers la connexion
            header('Location: ' . $BASE_URL_ROOT . 'index.php?entity=user&action=login&error=' . urlencode('Accès refusé. Veuillez vous connecter.'));
            exit;
        }
        
        // Vérification du rôle Administrateur (basé sur la session après connexion)
        if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
            // Pas Administrateur -> redirection vers la page d'accueil utilisateur
            header('Location: ' . $BASE_URL_ROOT . 'index.php?entity=event&action=list&error=' . urlencode('Accès non autorisé. Vous n\'avez pas les droits d\'administration.'));
            exit;
        }
    }
    public function adminIndex(): void {
        $this->checkAdminAccess();
        $sponsors = $this->sponsorModel->getAll();
        $title = "Liste des Sponsors";
        $view_path = $this->project_root_path . '/views/backend/admin/sponsors/index.php';
        
        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;
        
        extract(compact('sponsors', 'title', 'status', 'message'));
        require $view_path;
    }
    
    public function index(): void {
        $this->adminIndex(); 
    }

    public function edit(): void {
        $this->checkAdminAccess();
        global $BASE_URL;
        
        $sponsor = null;
        $sponsorId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if ($sponsorId) {
            $sponsor = $this->sponsorModel->getById($sponsorId);
            if (!$sponsor) {
                $this->redirectWithStatus(false, 'Sponsor non trouvé.', 'sponsor', 'adminIndex'); // Changé 'index' en 'adminIndex'
                return;
            }
            $title = 'Éditer le Sponsor : ' . htmlspecialchars($sponsor['nom_sponsor']);
        } else {
            $title = 'Ajouter un nouveau Sponsor';
        }

        extract([ 
            'sponsor' => $sponsor,
            'title' => $title,
            'BASE_URL' => $BASE_URL ?? '/',
            'BASE_URL_ROOT' => $GLOBALS['BASE_URL_ROOT'] ?? '/'
        ]);
        
        $view_path = $this->project_root_path . '/views/backend/admin/sponsors/edit.php';
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue Edit Sponsor est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }

    public function save(): void {
        $this->checkAdminAccess();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithStatus(false, 'Méthode non autorisée.', 'sponsor', 'adminIndex');
            return;
        }

        $data = [
            'sponsor_id' => filter_input(INPUT_POST, 'sponsor_id', FILTER_VALIDATE_INT),
            'nom_sponsor' => filter_input(INPUT_POST, 'nom_sponsor', FILTER_SANITIZE_FULL_SPECIAL_CHARS), 
            'montant_sponsor' => filter_input(INPUT_POST, 'montant_sponsor', FILTER_VALIDATE_FLOAT) ?? 0.0, 
            'site_web' => filter_input(INPUT_POST, 'site_web', FILTER_SANITIZE_URL),
        ];
        
        $errors = [];
        if (empty($data['nom_sponsor'])) {
            $errors[] = 'Le nom du sponsor est requis.';
        }
        if (empty($data['site_web'])) {
            $errors[] = 'Un site web est requis.';
        }
        
        if (!empty($errors)) {
            $error_msg = implode(' | ', $errors);
            $id = $data['sponsor_id'] ?? null;
            $this->redirectWithError($error_msg, $id, 'sponsor', 'edit'); 
            return;
        }

        $message = '';
        $success = false;
        
        try {
            if (!$data['sponsor_id']) {
                $success = $this->sponsorModel->create($data);
                $message = $success ? 'Sponsor créé avec succès.' : 'Erreur SQL lors de la création du sponsor.';
            } else {
                $success = $this->sponsorModel->update($data);
                $message = $success ? 'Sponsor mis à jour avec succès.' : 'Erreur lors de la mise à jour du sponsor.';
            }
        } catch (\Exception $e) {
            error_log("Sponsor save error: " . $e->getMessage());
            $success = false;
            $message = 'Erreur critique de base de données. (Vérifiez le message exact dans vos logs)'; 
        }
        
        $this->redirectWithStatus($success, $message, 'sponsor', 'adminIndex'); 
    }
    public function delete(): void {
        $this->checkAdminAccess();
        $sponsorId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if (!$sponsorId) {
            $this->redirectWithStatus(false, 'ID manquant pour la suppression.', 'sponsor', 'adminIndex'); 
            return;
        }

        $success = $this->sponsorModel->delete($sponsorId);
        
        $message = $success ? 'Sponsor supprimé avec succès.' : 'Erreur lors de la suppression du sponsor. (Vérifiez les clés étrangères dans la DB)';
        
        $this->redirectWithStatus($success, $message, 'sponsor', 'adminIndex'); 
    }
    public function association(): void {
        $this->checkAdminAccess();
        $title = "Gestion des Associations Sponsors/Événements";
        $events = $this->eventModel->getAll(); 
        $all_sponsors = $this->sponsorModel->getAll(); 
        
        $selected_event_id = isset($_GET['id']) ? (int)$_GET['id'] : null;
        $associated_ids = []; 

        if ($selected_event_id !== null && $selected_event_id > 0) {
            $associated_ids = $this->sponsorModel->getAssociatedSponsorIds($selected_event_id);
        }

        $action = 'association'; 
        $view_path = $this->project_root_path . '/views/backend/admin/sponsors/index.php';

        extract(compact('title', 'events', 'all_sponsors', 'selected_event_id', 'associated_ids', 'action'));
        require $view_path;
    }
    public function save_association(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithError("Méthode de requête non valide pour l'association.", null, 'sponsor', 'association');
            return;
        }

        $event_id = (int)($_POST['event_id'] ?? 0);
        $sponsor_ids = $_POST['sponsors'] ?? []; 

        if ($event_id <= 0) {
            $this->redirectWithError("Événement non valide pour l'association.", null, 'sponsor', 'association');
            return;
        }

        $sponsor_ids = array_map('intval', (array)$sponsor_ids);

        $success = $this->sponsorModel->updateEventSponsors($event_id, $sponsor_ids);

        $message = $success ? 
                        "Associations de sponsors mises à jour avec succès pour l'événement ID: {$event_id}." : 
                        "Erreur lors de la mise à jour des associations de sponsors.";

        $this->redirectWithStatus($success, $message, 'sponsor', 'association', ['id' => $event_id]);
    }

    
    private function redirectWithStatus(bool $success, string $message, string $entity, string $action, array $params = []): void {
        $root = $GLOBALS['BASE_URL_ROOT'] ?? '/innova_tech/'; 
        
        $status = $success ? 'success' : 'error';
        $params['status'] = $status;
        $params['message'] = urlencode($message);

        $query = http_build_query($params);
        header("Location: {$root}index.php?entity={$entity}&action={$action}&{$query}");
        exit;
    }

    private function redirectWithError(string $message, ?int $id = null, string $entity = 'sponsor', string $action = 'edit'): void {
        $root = $GLOBALS['BASE_URL_ROOT'] ?? '/innova_tech/';
        
        $params = ['status' => 'error', 'message' => urlencode($message)];
        if ($id !== null && $id > 0) {
             $params['id'] = $id;
        }
        $query = http_build_query($params);
        header("Location: {$root}index.php?entity={$entity}&action={$action}&{$query}");
        exit;
    }
}