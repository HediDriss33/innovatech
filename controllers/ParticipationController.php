<?php
declare(strict_types=1);
class ParticipationController {
    private PDO $pdo;
    private EventModel $eventModel;
    private SponsorModel $sponsorModel;
    private ParticipationModel $participationModel; 
    private string $base_path; 

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->base_path = __DIR__ . '/..'; 
        if (!class_exists('EventModel')) { require_once $this->base_path . '/models/EventModel.php'; }
        if (!class_exists('SponsorModel')) { require_once $this->base_path . '/models/SponsorModel.php'; }
        if (!class_exists('ParticipationModel')) { require_once $this->base_path . '/models/ParticipationModel.php'; }
        $this->eventModel = new EventModel($pdo);
        $this->sponsorModel = new SponsorModel($pdo);
        $this->participationModel = new ParticipationModel($pdo);
    }
    private function generateRedirectUrl(string $entity, string $action = 'index', array $params = []): string {
        $url = "index.php?entity={$entity}&action={$action}";
        foreach ($params as $key => $value) {
            $url .= "&" . urlencode((string)$key) . "=" . urlencode((string)$value);
        }
        return $url;
    }
    public function show(): void {
        global $BASE_URL;
        
        $events = $this->eventModel->getAllFutureEvents();
        $sponsors = $this->sponsorModel->getAll(); 
        
        $errors = $_SESSION['errors'] ?? [];
        $old_input = $_SESSION['old_post'] ?? [];
        
        unset($_SESSION['errors'], $_SESSION['old_post']);
        
        require $this->base_path . '/views/frontend/user/participate.php';
    }
    public function register(): void {
        $this->show();
    }


    public function store(): void {
        
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . $this->generateRedirectUrl('participation', 'show'));
            exit;
        }

        $data = [
            'event_id' => filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT),
            'nom' => trim(filter_input(INPUT_POST, 'nom', FILTER_SANITIZE_FULL_SPECIAL_CHARS)),
            'prenom' => trim(filter_input(INPUT_POST, 'prenom', FILTER_SANITIZE_FULL_SPECIAL_CHARS)),
            'email' => filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL),
            'telephone' => trim(filter_input(INPUT_POST, 'telephone', FILTER_SANITIZE_FULL_SPECIAL_CHARS))
        ];

        $errors = [];
        if (!$data['event_id'] || $data['event_id'] <= 0) { 
             $errors[] = "Veuillez sélectionner un événement valide."; 
        } else {
             if (!$this->eventModel->getById($data['event_id'])) {
                 $errors[] = "L'événement sélectionné n'existe pas ou n'est plus disponible.";
             }
        }
        if (empty($data['nom'])) { $errors[] = "Le nom est requis."; }
        if (empty($data['prenom'])) { $errors[] = "Le prénom est requis."; }
        if (!$data['email']) { $errors[] = "Une adresse email valide est requise."; }
        if (!empty($data['telephone']) && !preg_match('/^[0-9\s\+\(\)-]{5,20}$/', $data['telephone'])) {
             $errors[] = "Le format du numéro de téléphone n'est pas valide.";
        }

        if (empty($errors) && $data['event_id'] && $this->participationModel->isAlreadyParticipating($data['email'], $data['event_id'])) {
             $errors[] = "Vous êtes déjà inscrit à cet événement avec cette adresse email.";
        }
        if (!empty($errors)) {
            $_SESSION['errors'] = array_merge(["❌ **Erreur lors de l'inscription.** Veuillez vérifier les champs ci-dessous."], $errors);
            $_SESSION['old_post'] = $data;
            $redirect_params = ['status' => 'error'];
            if ($data['event_id']) { $redirect_params['event_id'] = $data['event_id']; }
            header('Location: ' . $this->generateRedirectUrl('participation', 'show', $redirect_params));
            exit;
        }
        try {
            if ($this->participationModel->create($data)) {
                header('Location: ' . $this->generateRedirectUrl('participation', 'show', ['status' => 'success', 'message' => 'inscription_succes']));
                exit;
            } else {
                $_SESSION['errors'] = ["❌ **Erreur lors de l'inscription.** L'enregistrement de votre participation a échoué. Veuillez réessayer. (Erreur DB interne)"];
                $_SESSION['old_post'] = $data;
                header('Location: ' . $this->generateRedirectUrl('participation', 'show', ['event_id' => $data['event_id'], 'status' => 'error']));
                exit;
            }
        } catch (Exception $e) {
            $_SESSION['errors'] = ["❌ **Erreur fatale.** Une erreur inattendue est survenue : " . $e->getMessage()];
            $_SESSION['old_post'] = $data;
            header('Location: ' . $this->generateRedirectUrl('participation', 'show', ['event_id' => $data['event_id'], 'status' => 'error']));
            exit;
        }
    }
    public function home(): void {
          $this->index(); 
    }
    public function index(): void { 
        global $BASE_URL; 
        
        $total_participations = $this->participationModel->countAll();
        $participations_list = $this->participationModel->getAllSimple(); 

        extract([
            'total_participations' => $total_participations,
            'participations_list' => $participations_list, 
            'title' => "Gérer les Participations"
        ]);
        
        require_once $this->base_path . '/views/backend/admin/participation/index.php';
    }
    public function report(): void {
        header('Location: ' . $this->generateRedirectUrl('participation', 'index'));
        exit;
    }
    public function participants(): void {
        global $BASE_URL; 
        
        $eventId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if (!$eventId) {
            header('Location: ' . $this->generateRedirectUrl('event', 'index', ['status' => 'error', 'message' => 'ID d\'événement manquant ou invalide.']));
            exit();
        }
        $total_participants_event = $this->participationModel->countByEventId($eventId); 

        $participants = $this->participationModel->getParticipantsByEvent($eventId);
        $event = $this->eventModel->getById($eventId);
        
        if (!$event) {
            header('Location: ' . $this->generateRedirectUrl('event', 'index', ['status' => 'error', 'message' => 'event_introuvable']));
            exit();
        }
        
        extract([
            'participants' => $participants,
            'event' => $event,
            'total_participants_event' => $total_participants_event,
            'title' => "Participants: " . htmlspecialchars($event['nom_event'])
        ]);
        
        require_once $this->base_path . '/views/backend/admin/participation/report.php'; 
    }

    public function delete(): void {
        $participationId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        
        if (!$participationId) {
            header('Location: ' . $this->generateRedirectUrl('participation', 'index', ['status' => 'error', 'message' => 'parametre_suppression_manquant']));
            exit();
        }
        
        if ($this->participationModel->deleteById($participationId)) {
            $message = 'participant_supprime_succes';
            $status = 'success';
        } else {
            $message = 'echec_suppression_participant_db';
            $status = 'error';
        }
        
        header("Location: " . $this->generateRedirectUrl('participation', 'index', ['status' => $status, 'message' => $message]));
        exit();
    }
}