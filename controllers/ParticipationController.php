<?php
declare(strict_types=1);
namespace controllers;

use \PDO;
use \models\ParticipationModel; 
use \models\EventModel; 
use \models\SponsorModel; 
use \models\Utilisateur;

class ParticipationController {
    
    private \PDO $pdo;
    private ParticipationModel $participationModel;
    private EventModel $eventModel; 
    private SponsorModel $sponsorModel;
    private string $project_root_path; 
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
        $this->utilisateurModel = $utilisateurModel;
        $this->project_root_path = $project_root_path;
    }

    private function generateRedirectUrl(string $entity, string $action = 'index', array $params = []): string {
        global $BASE_URL_ROOT; 
        $root = $BASE_URL_ROOT ?? '/innova_tech/'; 
        $url = "{$root}index.php?entity={$entity}&action={$action}";
        foreach ($params as $key => $value) {
            $url .= "&" . urlencode((string)$key) . "=" . urlencode((string)$value);
        }
        return $url;
    }

public function create(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ' . $this->generateRedirectUrl('event', 'show', ['error' => urlencode('Méthode non autorisée')]));
        exit;
    }

    $eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
    if (!$eventId) {
        header('Location: ' . $this->generateRedirectUrl('event', 'index', ['error' => urlencode('Événement non spécifié.')]));
        exit;
    }
    $maxCapacity = $this->eventModel->getCapacity($eventId);
    $currentParticipants = $this->participationModel->countApprovedByEventId($eventId); 
    
    if ($maxCapacity !== null && $maxCapacity > 0 && $currentParticipants >= $maxCapacity) {
        header('Location: ' . $this->generateRedirectUrl('event', 'show', [
            'id' => $eventId,
            'status' => 'error',
            'message' => urlencode("L'événement est complet (Capacité maximale atteinte : {$maxCapacity} participants).")
        ]));
        exit;
    }
    $data = [
        'event_id' => $eventId,
        'nom' => filter_input(INPUT_POST, 'nom_participant', FILTER_SANITIZE_STRING),
        'prenom' => filter_input(INPUT_POST, 'prenom_participant', FILTER_SANITIZE_STRING),
        'email' => filter_input(INPUT_POST, 'email_participant', FILTER_SANITIZE_EMAIL),
        'telephone' => filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_STRING),
        'user_id' => $_SESSION['user_id'] ?? null, 
    ];
    if ($data['user_id'] === null && $data['email'] === null) {
        header('Location: ' . $this->generateRedirectUrl('event', 'show', [
            'id' => $eventId,
            'status' => 'error',
            'message' => urlencode("L'adresse e-mail est requise pour les utilisateurs non connectés.")
        ]));
        exit;
    }
    if ($this->participationModel->userAlreadyParticipated($eventId, $data['email'], $data['user_id'])) {
         header('Location: ' . $this->generateRedirectUrl('event', 'show', [
            'id' => $eventId,
            'status' => 'warning',
            'message' => urlencode("Vous êtes déjà inscrit(e) à cet événement.")
        ]));
        exit;
    }


    if ($this->participationModel->create($data)) {
        $message = "Votre demande d'inscription a été soumise avec succès. Statut initial : " . ($data['user_id'] ? 'Approuvée' : 'En attente de modération') . ".";
        $status = 'success';
    } else {
        $message = "Erreur lors de l'enregistrement de votre participation.";
        $status = 'error';
    }
    header('Location: ' . $this->generateRedirectUrl('event', 'show', [
        'id' => $eventId,
        'status' => $status,
        'message' => urlencode($message)
    ]));
    exit;
}
private function checkAdminAccess(): void {
    global $BASE_URL_ROOT;
    if (!isset($_SESSION['id'])) {
        // Pas connecté -> redirection vers la connexion
        header('Location: ' . $this->generateRedirectUrl('user', 'login', ['error' => urlencode('Accès refusé. Veuillez vous connecter.')]));
        exit;
    }
    
    // Utilisation de $_SESSION['role'] = 'admin' (standardisé avec EventController/SponsorController)
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        // Pas Administrateur -> redirection vers la page d'accueil utilisateur
        header('Location: ' . $this->generateRedirectUrl('event', 'list', ['error' => urlencode('Accès non autorisé. Vous n\'avez pas les droits d\'administration.')]));
        exit;
    }}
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
    public function updateStatus(): void 
    {
        $this->checkAdminAccess();
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $_SESSION['error_message'] = "Méthode non autorisée.";
            header('Location: ' . $this->generateRedirectUrl('participation', 'index'));
            exit;
        }
        $participationId = filter_input(INPUT_POST, 'participation_id', FILTER_VALIDATE_INT);
        $newStatus = filter_input(INPUT_POST, 'new_status', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        $currentFilter = filter_input(INPUT_GET, 'filter', FILTER_SANITIZE_FULL_SPECIAL_CHARS) ?? 'all';

        if (!$participationId || !$newStatus) {
            $_SESSION['error_message'] = "ID ou statut manquant.";
            header('Location: ' . $this->generateRedirectUrl('participation', 'index', ['filter' => $currentFilter]));
            exit;
        }
        $success = $this->participationModel->updateStatus($participationId, $newStatus);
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
    }}