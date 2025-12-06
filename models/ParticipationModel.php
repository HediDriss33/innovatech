<?php
declare(strict_types=1);
class ParticipationModel {
    
    private PDO $pdo; 
    private string $table = 'participation'; 
    private string $eventTable = 'events'; 

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    public function create(array $data): bool {
        try {
            $query = "INSERT INTO {$this->table} (event_id, nom_participant, prenom_participant, email_participant, telephone, date_inscription) 
                      VALUES (:event_id, :nom_participant, :prenom_participant, :email_participant, :telephone, NOW())"; 
            
            $stmt = $this->pdo->prepare($query); 
            
            return $stmt->execute([
                ':event_id' => $data['event_id'],
                ':nom_participant' => $data['nom'], 
                ':prenom_participant' => $data['prenom'], 
                ':email_participant' => $data['email'], 
                ':telephone' => $data['telephone'] ?? null
            ]); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::create: " . $e->getMessage());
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

    public function isAlreadyParticipating(string $email, int $eventId): bool {
        try {
            $query = "SELECT COUNT(*) FROM {$this->table} WHERE email_participant = :email AND event_id = :event_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':email' => $email, ':event_id' => $eventId]);
            return (int)$stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::isAlreadyParticipating: " . $e->getMessage());
            return false;
        }
    }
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
    
    public function countByEventId(int $eventId): int {
          try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table} WHERE event_id = :event_id");
            $stmt->execute([':event_id' => $eventId]);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erreur PDO - ParticipationModel::countByEventId: " . $e->getMessage());
            return 0;
        }
    }
}