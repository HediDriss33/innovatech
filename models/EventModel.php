<?php
declare(strict_types=1);
class EventModel { 
    
    private PDO $pdo;
    private string $table = 'events'; 
    private string $participation_table = 'participation'; 

    public function __construct(PDO $pdo) { 
        $this->pdo = $pdo; 
    }
    
    /**
     * Récupère un événement par ID, incluant la capacité maximale.
     */
    public function getById(int $id): array|bool { 
        try {
            $query = "SELECT 
                          event_id, 
                          nom_event, 
                          date_event, 
                          lieu, 
                          description_event, 
                          image,
                          max_participants 
                      FROM {$this->table}
                      WHERE event_id = :id";
            
            $stmt = $this->pdo->prepare($query); 
            $stmt->execute([':id' => $id]); 
            return $stmt->fetch(PDO::FETCH_ASSOC); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::getById: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Insère un nouvel événement dans la base de données.
     */
    public function create(array $data): bool {
        $query = "INSERT INTO events (nom_event, description_event, date_event, lieu, image, max_participants) 
                  VALUES (:nom_event, :description_event, :date_event, :lieu, :image, :max_participants)";
        
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':nom_event', $data['nom'], PDO::PARAM_STR);
            $description = $data['description'] ?? null;
            $stmt->bindValue(':description_event', $description, PDO::PARAM_STR); 
            
            $stmt->bindValue(':date_event', $data['date_event'], PDO::PARAM_STR); 
            $stmt->bindValue(':lieu', $data['lieu'], PDO::PARAM_STR);
            $stmt->bindValue(':image', $data['image'] ?? null, PDO::PARAM_STR);
            $stmt->bindValue(':max_participants', $data['max_participants'] ?? 0, PDO::PARAM_INT);

            return $stmt->execute(); 

        } catch (PDOException $e) {
            error_log("ERREUR SQL FATALE lors de la création d'événement: " . $e->getMessage());
            return false; 
        }
    }
    
    /**
     * Met à jour un événement existant.
     */
    public function update(array $data): bool {
        try {
            $query = "UPDATE {$this->table}
                      SET nom_event = :nom_event, 
                          description_event = :description_event, 
                          date_event = :date_event, 
                          lieu = :lieu, 
                          image = :image,
                          max_participants = :max_participants
                      WHERE event_id = :event_id";
            
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute([
                ':nom_event' => $data['nom_event'],
                ':description_event' => $data['description_event'] ?? '',
                ':date_event' => $data['date_event'],
                ':lieu' => $data['lieu'] ?? null,
                ':image' => $data['image'] ?? null,
                ':max_participants' => $data['max_participants'] ?? 0, 
                ':event_id' => $data['event_id']
            ]);
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::update: " . $e->getMessage());
            return false;
        }
    }
    
    public function delete(int $id): bool { 
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE event_id = :id"); 
            return $stmt->execute([':id' => $id]); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::delete: " . $e->getMessage());
            return false;
        }
    }
    
    public function getAll(): array {
        try {
            $query = "SELECT event_id, nom_event, date_event, lieu, description_event, image, max_participants FROM {$this->table} ORDER BY date_event DESC";
            
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::getAll: " . $e->getMessage());
            return [];
        }
    }
    
    public function getRecent(int $limit = 5): array {
        try {
            $query = "SELECT event_id, nom_event, date_event, lieu, description_event, image, max_participants FROM {$this->table} ORDER BY date_event DESC LIMIT :limit";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::getRecent: " . $e->getMessage());
            return [];
        }
    }

    public function countAll(): int { 
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table}");
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::countAll: " . $e->getMessage());
            return 0;
        }
    }

    public function countUpcomingEvents(): int { 
        try {
            $sql = "SELECT COUNT(*) FROM {$this->table} WHERE date_event >= CURDATE()";
            $stmt = $this->pdo->prepare($sql); 
            $stmt->execute(); 
            return (int)$stmt->fetchColumn(); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::countUpcomingEvents: " . $e->getMessage());
            return 0;
        }
    }
    
    public function countAllParticipants(): int { 
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->participation_table}"); 
            $stmt->execute(); 
            return (int)$stmt->fetchColumn(); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::countAllParticipants: " . $e->getMessage());
            return 0;
        }
    } 
    
    public function getAllFutureEvents(): array { 
        try {
            $sql = "SELECT event_id, nom_event, date_event, lieu, description_event, image, max_participants FROM {$this->table} WHERE date_event >= CURDATE() ORDER BY date_event ASC";
            $stmt = $this->pdo->prepare($sql); 
            $stmt->execute(); 
            return $stmt->fetchAll(PDO::FETCH_ASSOC); 
        } catch (PDOException $e) {
            error_log("Erreur SQL lors de la récupération des événements futurs: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Calcule le nombre de participants pour un événement donné.
     */
    public function countParticipants(int $eventId): int { 
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->participation_table} WHERE event_id = :event_id"); 
            $stmt->execute([':event_id' => $eventId]); 
            return (int)$stmt->fetchColumn(); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::countParticipants: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Récupère les 5 événements les plus récents avec le compte de participants (Dashboard).
     */
    public function getEventsWithParticipationCount(): array {
        try {
            $query = "
                SELECT 
                    e.*, 
                    e.max_participants, 
                    COUNT(p.participation_id) AS participation_count
                FROM {$this->table} e
                LEFT JOIN {$this->participation_table} p ON e.event_id = p.event_id
                GROUP BY e.event_id, e.nom_event, e.date_event, e.lieu, e.description_event, e.image, e.max_participants
                ORDER BY e.date_event DESC
                LIMIT 5
            ";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::getEventsWithParticipationCount: " . $e->getMessage());
            return [];
        }
    }

    /**
     * NOUVELLE MÉTHODE : Récupère TOUS les événements avec le compte de participants (Liste Admin complète).
     * CORRECTION : Suppression de la clause LIMIT.
     */
    public function getAllEventsWithParticipationCount(): array {
        try {
            $query = "
                SELECT 
                    e.*, 
                    e.max_participants, 
                    COUNT(p.participation_id) AS participation_count
                FROM {$this->table} e
                LEFT JOIN {$this->participation_table} p ON e.event_id = p.event_id
                GROUP BY e.event_id, e.nom_event, e.date_event, e.lieu, e.description_event, e.image, e.max_participants
                ORDER BY e.date_event DESC
            ";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::getAllEventsWithParticipationCount: " . $e->getMessage());
            return [];
        }
    }
}