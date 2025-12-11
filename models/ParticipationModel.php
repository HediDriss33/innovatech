<?php
declare(strict_types=1);
class ParticipationModel {
    
    private PDO $pdo; 
    private string $table = 'participation'; 
    // Correction: Assurez-vous que le nom de la table correspond à la réalité
    private string $eventTable = 'evenement'; // J'ai supposé 'evenement' ou 'event' au lieu de 'events'

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    
    // ------------------------------------
    // --- CRUD ---
    // ------------------------------------
    
// Fichier : models/ParticipationModel.php (Méthode create)

public function create(array $data): bool {
    try {
        $query = "INSERT INTO {$this->table} (event_id, nom_participant, prenom_participant, email_participant, telephone, date_inscription) 
                  VALUES (:event_id, :nom_participant, :prenom_participant, :email_participant, :telephone, NOW())"; 
        
        $stmt = $this->pdo->prepare($query); 
        
        // CORRECTION DE L'EMAIL : S'assurer qu'il est bien string, même s'il est filtré
        $email_val = $data['email'] === false ? '' : $data['email']; 
        
        // L'exécution peut échouer ici (colonnes, NOT NULL, contrainte UNIQUE)
        $success = $stmt->execute([
            ':event_id' => $data['event_id'],
            ':nom_participant' => $data['nom'], 
            ':prenom_participant' => $data['prenom'], 
            ':email_participant' => $email_val, 
            ':telephone' => $data['telephone'] ?? null
        ]); 
        
        if (!$success) {
            // Si execute retourne false, c'est une erreur subtile (e.g. mauvais type, problème de clé)
            error_log("ParticipationModel::create - Échec de l'exécution de la requête. Vérifiez les types de données.");
        }
        
        return $success;

    } catch (PDOException $e) {
        // En cas d'exception (e.g. Contrainte UNIQUE violée, Nom de colonne/table invalide)
        $error_message = $e->getMessage();
        error_log("Erreur PDO - ParticipationModel::create: " . $error_message);

        // Cette ligne est cruciale pour le débogage : elle permet au contrôleur de savoir pourquoi ça a échoué.
        // On stocke l'erreur réelle en session pour un débogage temporaire (À retirer en production !)
        $_SESSION['debug_error_db'] = $error_message; 
        
        return false;
    }
}
    public function deleteById(int $participationId): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE participation_id = :id"); 
            return $stmt->execute([':id' => $participationId]); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::deleteById: " . $e->getMessage());
            return false;
        }
    }

    // ------------------------------------
    // --- Méthodes requises par le ParticipationController (ALIAS) ---
    // ------------------------------------

    /**
     * @SEE countParticipantsByEvent : Alias pour le contrôleur.
     */
    public function countByEventId(int $eventId): int {
        return $this->countParticipantsByEvent($eventId);
    }

    /**
     * @SEE userAlreadyParticipated : Alias pour le contrôleur.
     */
    public function isAlreadyParticipating(string $email, int $eventId): bool {
        return $this->userAlreadyParticipated($eventId, $email);
    }

    // ------------------------------------
    // --- Logique Métier (Capacité et Unicité) ---
    // ------------------------------------

    /**
     * Vérifie si un utilisateur (par email) a déjà participé à cet événement.
     */
    public function userAlreadyParticipated(int $eventId, string $email): bool {
        try {
            $query = "SELECT COUNT(*) FROM {$this->table} WHERE email_participant = :email AND event_id = :event_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':email' => $email, ':event_id' => $eventId]);
            return (int)$stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::userAlreadyParticipated: " . $e->getMessage());
            return true; 
        }
    }

    /**
     * Compte le nombre actuel de participants pour un événement.
     */
    public function countParticipantsByEvent(int $eventId): int {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table} WHERE event_id = :event_id");
            $stmt->execute([':event_id' => $eventId]);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::countParticipantsByEvent: " . $e->getMessage());
            return 0; 
        }
    }

    // ------------------------------------
    // --- Récupération et Statistiques ---
    // ------------------------------------
    
    public function countAllParticipants(): int {
          try {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM {$this->table}");
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::countAllParticipants: " . $e->getMessage());
            return 0;
        }
    }

    public function getRecent(int $limit = 5): array {
        try {
            $query = "SELECT p.nom_participant, p.prenom_participant, p.date_inscription, e.nom_event 
                      FROM {$this->table} p
                      LEFT JOIN {$this->eventTable} e ON p.event_id = e.event_id
                      ORDER BY p.date_inscription DESC LIMIT :limit";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::getRecent: " . $e->getMessage());
            return [];
        }
    }
    
    public function getAllSimple(): array {
        try {
            $query = "SELECT * FROM {$this->table} ORDER BY date_inscription DESC";
            $stmt = $this->pdo->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::getAllSimple: " . $e->getMessage());
            return [];
        }
    }
    
    public function countAll(): int { 
        return $this->countAllParticipants(); 
    }
}