<?php
declare(strict_types=1);

class SponsorController {
    
    private SponsorModel $sponsorModel;
    private EventModel $eventModel;
    private string $project_root_path;

    // Le constructeur reçoit les Models
    public function __construct(SponsorModel $sponsorModel, EventModel $eventModel, string $project_root_path) {
        $this->sponsorModel = $sponsorModel;
        $this->eventModel = $eventModel;
        $this->project_root_path = $project_root_path;
    }

    // --- CRUD : Index ---
    /**
     * Affiche la liste des sponsors (ou le formulaire d'association si l'action est 'association').
     */
    public function index(): void {
        $sponsors = $this->sponsorModel->getAll();
        $title = "Liste des Sponsors";
        $view_path = $this->project_root_path . '/views/backend/admin/sponsors/index.php';
        
        extract(compact('sponsors', 'title'));
        require $view_path;
    }

    // --- CRUD : Edit ---
    public function edit(): void {
        global $BASE_URL;
        
        $sponsor = null;
        $sponsorId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if ($sponsorId) {
            $sponsor = $this->sponsorModel->getById($sponsorId);
            if (!$sponsor) {
                // Utilisation de redirectWithStatus
                $this->redirectWithStatus(false, 'Sponsor non trouvé.', 'sponsor', 'index');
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

    // --- CRUD : Save ---
    public function save(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirectWithStatus(false, 'Méthode non autorisée.', 'sponsor', 'index');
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
            // Utilisation de redirectWithError pour rediriger vers la page d'édition avec l'ID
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
        } catch (Exception $e) {
            error_log("Sponsor save error: " . $e->getMessage());
            $success = false;
            $message = 'Erreur critique de base de données. (Vérifiez le message exact dans vos logs)'; 
        }
        
        $this->redirectWithStatus($success, $message, 'sponsor', 'index');
    }

    // --- CRUD : Delete ---
    public function delete(): void {
        $sponsorId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if (!$sponsorId) {
            $this->redirectWithStatus(false, 'ID manquant pour la suppression.', 'sponsor', 'index');
            return;
        }

        $success = $this->sponsorModel->delete($sponsorId);
        
        $message = $success ? 'Sponsor supprimé avec succès.' : 'Erreur lors de la suppression du sponsor. (Vérifiez les clés étrangères dans la DB)';
        
        $this->redirectWithStatus($success, $message, 'sponsor', 'index');
    }

    // --- LOGIQUE D'ASSOCIATION ---

    /**
     * Affiche l'interface d'association Sponsor <-> Événement.
     */
    public function association(): void {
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

    /**
     * Gère la soumission du formulaire d'association.
     */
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

        // 1. Convertir les IDs de sponsor en entiers
        $sponsor_ids = array_map('intval', (array)$sponsor_ids);

        // 2. Enregistrer l'association (le modèle vide et remplit)
        $success = $this->sponsorModel->updateEventSponsors($event_id, $sponsor_ids);

        $message = $success ? 
                   "Associations de sponsors mises à jour avec succès pour l'événement ID: {$event_id}." : 
                   "Erreur lors de la mise à jour des associations de sponsors.";

        // Redirection vers l'interface d'association
        $this->redirectWithStatus($success, $message, 'sponsor', 'association', ['id' => $event_id]);
    }
    
    // --- METHODES UTILITAIRES ---
    // Méthodes pour gérer les redirections
    
    private function redirectWithStatus(bool $success, string $message, string $entity, string $action, array $params = []): void {
        $status = $success ? 'success' : 'error';
        $params['status'] = $status;
        $params['message'] = urlencode($message);

        $query = http_build_query($params);
        header("Location: index.php?entity={$entity}&action={$action}&{$query}");
        exit;
    }

    private function redirectWithError(string $message, ?int $id = null, string $entity = 'sponsor', string $action = 'edit'): void {
        $params = ['status' => 'error', 'message' => urlencode($message)];
        if ($id !== null && $id > 0) {
             $params['id'] = $id;
        }
        $query = http_build_query($params);
        header("Location: index.php?entity={$entity}&action={$action}&{$query}");
        exit;
    }
}