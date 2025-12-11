<?php
declare(strict_types=1);

class ParticipationController {
    private PDO $pdo;
    private EventModel $eventModel;
    private SponsorModel $sponsorModel;
    private ParticipationModel $participationModel; 
    private string $base_path; 

    // Simulation d'un utilisateur connecté ou pour tester la pré-inscription
    private const CURRENT_USER_EMAIL = 'utilisateur_test@exemple.com'; 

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
    
    /**
     * Affiche la liste des événements disponibles pour la participation (Frontend).
     */
    public function show(): void {
        global $BASE_URL;
        
        $events = $this->eventModel->getAllFutureEvents();
        $sponsors = $this->sponsorModel->getAll(); 
        
        // ENRICHISSEMENT DES DONNÉES DES ÉVÉNEMENTS
        if (!empty($events)) {
            $enriched_events = [];
            foreach ($events as $event) {
                $eventId = (int)($event['event_id'] ?? 0);
                
                $current_participants = 0;
                if ($eventId > 0) {
                    $current_participants = $this->participationModel->countByEventId($eventId);
                }
                
                // Vérifie si l'utilisateur (simulé/connecté) est déjà inscrit
                $user_registered = false;
                if (!empty(self::CURRENT_USER_EMAIL) && $eventId > 0) {
                    $user_registered = $this->participationModel->isAlreadyParticipating(self::CURRENT_USER_EMAIL, $eventId);
                }
                
                // Ajout des métadonnées
                $event['current_participants'] = $current_participants;
                $event['user_registered'] = $user_registered;
                $event['max_participants'] = (int)($event['max_participants'] ?? 0);
                
                $enriched_events[] = $event;
            }
            $events = $enriched_events;
        }

        $errors = $_SESSION['errors'] ?? [];
        $old_input = $_SESSION['old_post'] ?? [];
        
        // La vue doit gérer l'unset (voir ma suggestion précédente pour participate.php)
        // unset($_SESSION['errors'], $_SESSION['old_post']);
        
        require $this->base_path . '/views/frontend/user/participate.php';
    }
    
    public function register(): void {
        $this->show();
    }


    /**
     * Traite la soumission du formulaire d'inscription.
     */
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
        $event = null;

        // 1. Validation de l'ID d'événement
        if (!$data['event_id'] || $data['event_id'] <= 0) { 
             $errors[] = "Veuillez sélectionner un événement valide."; 
        } else {
             // Vérification de l'existence de l'événement et récupération des détails
             $event = $this->eventModel->getById($data['event_id']);

             if (!$event) {
                 $errors[] = "L'événement sélectionné n'existe pas ou n'est plus disponible.";
             } else {
                 // 2. VERIFICATION DE LA CAPACITÉ
                 $max_participants = (int)($event['max_participants'] ?? 0);
                 $current_participants = $this->participationModel->countByEventId($data['event_id']);
                 
                 if ($max_participants > 0 && $current_participants >= $max_participants) {
                     $errors[] = "L'événement est complet. Les {$max_participants} places ont été pourvues.";
                 }
             }
        }
        
        // 3. Validation des champs de formulaire
        if (empty($data['nom'])) { $errors[] = "Le nom est requis."; }
        if (empty($data['prenom'])) { $errors[] = "Le prénom est requis."; }
        // Note: Si filter_input(FILTER_VALIDATE_EMAIL) échoue, $data['email'] vaut FALSE. 
        if (!$data['email']) { $errors[] = "Une adresse email valide est requise."; }
        if (!empty($data['telephone']) && !preg_match('/^[0-9\s\+\(\)-]{5,20}$/', $data['telephone'])) {
             $errors[] = "Le format du numéro de téléphone n'est pas valide.";
        }

        // 4. VÉRIFICATION DU DOUBLE INSCRIPTION (PHP - Premier filtre)
        // On s'assure que $data['email'] est bien une chaîne non vide pour le modèle
        if (empty($errors) && $data['event_id'] && is_string($data['email']) && $this->participationModel->isAlreadyParticipating($data['email'], $data['event_id'])) {
             $errors[] = "Vous êtes déjà inscrit à cet événement avec cette adresse email.";
        }
        
        // --- REDIRECTION EN CAS D'ERREURS DE VALIDATION ---
        if (!empty($errors)) {
            $_SESSION['errors'] = $errors;
            $_SESSION['old_post'] = $data;
            
            $redirect_params = [];
            if ($data['event_id']) { $redirect_params['event_id'] = $data['event_id']; }
            
            header('Location: ' . $this->generateRedirectUrl('participation', 'show', $redirect_params));
            exit;
        }
        
        // TENTATIVE D'ENREGISTREMENT
        try {
            if ($this->participationModel->create($data)) {
                // Succès
                $redirect_params = $data['event_id'] ? ['status' => 'success', 'event_id' => $data['event_id']] : ['status' => 'success'];
                header('Location: ' . $this->generateRedirectUrl('participation', 'show', $redirect_params));
                exit;
            } else {
                // ÉCHEC (atteint si le modèle retourne FALSE, ERREUR DB PROBABLE)
                
                $error_message = "L'enregistrement de votre participation a échoué. Veuillez réessayer. (Erreur DB interne)";
                
                // NOUVEAU BLOC DE DÉBOGAGE : Récupère l'erreur PDO stockée par le Modèle.
                if (isset($_SESSION['debug_error_db'])) {
                    $db_error = htmlspecialchars($_SESSION['debug_error_db']);
                    $error_message .= " [DEBUG DB: " . $db_error . "]";
                    unset($_SESSION['debug_error_db']); // Nettoyer après utilisation
                }
                // FIN NOUVEAU BLOC
                
                // On revérifie si l'échec est dû au doublon (Contrainte UNIQUE)
                if ($this->participationModel->isAlreadyParticipating($data['email'], $data['event_id'])) {
                    $error_message = "Vous êtes **déjà inscrit** à cet événement avec cette adresse email. (Inscription bloquée)";
                }

                $_SESSION['errors'] = ["❌ **Erreur lors de l'inscription.** " . $error_message];
                $_SESSION['old_post'] = $data;
                
                $redirect_params = $data['event_id'] ? ['event_id' => $data['event_id']] : [];
                header('Location: ' . $this->generateRedirectUrl('participation', 'show', $redirect_params));
                exit;
            }
        } catch (Exception $e) {
            // Échec FATAL (Erreur PHP, etc.)
            $_SESSION['errors'] = ["❌ **Erreur fatale.** Une erreur inattendue est survenue : " . $e->getMessage()];
            $_SESSION['old_post'] = $data;
            
            $redirect_params = $data['event_id'] ? ['event_id' => $data['event_id']] : [];
            header('Location: ' . $this->generateRedirectUrl('participation', 'show', $redirect_params));
            exit;
        }
    } // FIN DE LA MÉTHODE STORE()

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
        
        // NOTE: Assurez-vous que ParticipationModel a getParticipantsByEvent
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
} // FIN DE LA CLASSE ParticipationController