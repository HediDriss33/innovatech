<?php
declare(strict_types=1);
namespace controllers;

use \PDO;
use \models\ParticipationModel; 
use \models\EventModel; 
use \models\SponsorModel; 

class ParticipationController {
    
    private \PDO $pdo;
    private ParticipationModel $participationModel;
    private EventModel $eventModel; 
    private SponsorModel $sponsorModel;
    private string $project_root_path; 

    // CORRECTION du constructeur : La syntaxe était incorrecte. 
    // Utilisation de l'injection de dépendances pour initialiser les propriétés.
    public function __construct(
        \PDO $pdo, 
        \models\EventModel $eventModel,           
        \models\SponsorModel $sponsorModel,      
        \models\ParticipationModel $participationModel, 
        string $project_root_path
    ) {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        $this->pdo = $pdo;
        $this->eventModel = $eventModel; 
        $this->sponsorModel = $sponsorModel;
        $this->participationModel = $participationModel;
        
        $this->project_root_path = $project_root_path;
    }

    private function generateRedirectUrl(string $entity, string $action = 'index', array $params = []): string {
        global $BASE_URL_ROOT; 
        // NOTE: Utilisation de $BASE_URL_ROOT qui doit être défini dans index.php
        $root = $BASE_URL_ROOT ?? '/innova_tech/'; 
        
        $url = "{$root}index.php?entity={$entity}&action={$action}";
        foreach ($params as $key => $value) {
            $url .= "&" . urlencode((string)$key) . "=" . urlencode((string)$value);
        }
        return $url;
    }
    
    // NOTE: Cette méthode est appelée au début de chaque action admin pour vérifier l'accès.
    private function checkAdminAccess(): void {
        if (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin']) {
            // Utilisation de la méthode générée pour la redirection
            header('Location: ' . $this->generateRedirectUrl('user', 'login', ['redirect' => 'participation']));
            exit;
        }
    }
    
    public function index(): void {
        $this->checkAdminAccess();

        global $BASE_URL_ROOT;
        
        $filter = $_GET['filter'] ?? 'all'; 
        $status = $_GET['status'] ?? null;
        $message = $_GET['message'] ?? null;

        try {
            $participations = $this->participationModel->getFilteredParticipations($filter);
            $pending_count = $this->participationModel->countPendingParticipations(); 
            
        } catch (\PDOException $e) {
            error_log("Erreur PDO dans ParticipationController::index: " . $e->getMessage());
            $participations = [];
            $pending_count = 0;
            $status = 'error';
            $message = urlencode('Erreur de base de données lors du chargement des participations.');
        }

        extract([
            'participations' => $participations,
            'filter' => $filter,
            'pending_count' => $pending_count,
            'status' => $status,
            'message' => $message,
            'BASE_URL_ROOT' => $BASE_URL_ROOT,
            'title' => 'Gestion des Participations',
        ]);

        $view_path = $this->project_root_path . '/views/backend/admin/participation/index.php';
        
        if (!file_exists($view_path)) {
            die("ERREUR FATALE: La vue Index Participation est introuvable. Chemin vérifié: " . $view_path);
        }
        require_once $view_path;
    }

    // NOUVELLE MÉTHODE CORRIGÉE : Utilise l'objet $this->participationModel injecté.
    public function updateStatus(): void 
    {
        $this->checkAdminAccess();
        
        // 1. VÉRIFICATION DE LA MÉTHODE HTTP (le formulaire envoie en POST)
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error_message'] = "Méthode non autorisée.";
            header('Location: ' . $this->generateRedirectUrl('participation', 'index'));
            exit;
        }

        // 2. RÉCUPÉRATION DES DONNÉES DU FORMULAIRE
        $participationId = filter_input(INPUT_POST, 'participation_id', FILTER_VALIDATE_INT);
        $newStatus = filter_input(INPUT_POST, 'new_status', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $currentFilter = filter_input(INPUT_GET, 'filter', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? 'all';

        if (!$participationId || !$newStatus) {
            $_SESSION['error_message'] = "ID ou statut manquant.";
            header('Location: ' . $this->generateRedirectUrl('participation', 'index', ['filter' => $currentFilter]));
            exit;
        }
        
        // 3. APPEL DU MODÈLE INJECTÉ ($this->participationModel)
        // La méthode updateStatus() du Modèle s'occupe de la DB et des vérifications de statut.
        $success = $this->participationModel->updateStatus($participationId, $newStatus);

        // 4. GESTION DE LA RÉPONSE ET REDIRECTION
        if ($success) {
            $_SESSION['success_message'] = "Le statut de la participation (ID: {$participationId}) a été mis à jour à '" . ucfirst($newStatus) . "'.";
        } else {
            $_SESSION['error_message'] = "Échec de la mise à jour du statut. Vérifiez les logs.";
        }

        header('Location: ' . $this->generateRedirectUrl('participation', 'index', ['filter' => $currentFilter]));
        exit;
    }

    public function delete(): void {
        $this->checkAdminAccess(); 

        $participationId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$participationId) {
            $message = 'ID de participation manquant ou invalide.';
            $status = 'error';
        } else {
            // Utilisation du modèle injecté
            if ($this->participationModel->delete($participationId)) {
                $message = 'Participation supprimée avec succès.';
                $status = 'success';
            } else {
                $message = 'Échec de la suppression de la participation.';
                $status = 'error';
            }
        }
        
        $current_filter = $_GET['filter'] ?? 'all';
        header('Location: ' . $this->generateRedirectUrl('participation', 'index', [
            'status' => $status, 
            'message' => urlencode($message),
            'filter' => $current_filter
        ]));
        exit;
    }
}