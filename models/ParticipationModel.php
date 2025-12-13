<?php
declare(strict_types=1);
namespace models;

use \PDO; 
use \PDOException; 

class ParticipationModel {
    
    private \PDO $pdo; 
    private string $table = 'participation';
    private string $event_table = 'events'; 
    private string $user_table = 'users'; 

    public function __construct(\PDO $pdo) {
        $this->pdo = $pdo;
        // Ceci est une bonne pratique pour le développement
        $this->pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION); 
    }

    // =================================================================================
    // 1. CRUD ET ACTIONS
    // =================================================================================

    public function create(array $data): bool {
        $initial_status = ($data['user_id'] ?? null) !== null ? 'approved' : 'pending';
        
        $query = "INSERT INTO {$this->table} 
                    (event_id, nom_participant, prenom_participant, email_participant, telephone_participant, user_id, date_inscription, status)
                    VALUES 
                    (:event_id, :nom_participant, :prenom_participant, :email_participant, :telephone, :user_id, NOW(), :status)";
        
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':event_id', $data['event_id'], \PDO::PARAM_INT); 
            $stmt->bindValue(':nom_participant', $data['nom'] ?? null, \PDO::PARAM_STR);
            $stmt->bindValue(':prenom_participant', $data['prenom'] ?? null, \PDO::PARAM_STR);
            $stmt->bindValue(':email_participant', $data['email'] ?? null, \PDO::PARAM_STR);
            $stmt->bindValue(':telephone', $data['telephone'] ?? null, \PDO::PARAM_STR);
            $stmt->bindValue(':user_id', $data['user_id'] ?? null, $data['user_id'] === null ? \PDO::PARAM_NULL : \PDO::PARAM_INT); 
            $stmt->bindValue(':status', $initial_status, \PDO::PARAM_STR);

            return $stmt->execute();

        } catch (\PDOException $e) { 
            error_log("ERREUR SQL lors de la création de participation: " . $e->getMessage());
            $_SESSION['debug_error_db'] = $e->getMessage();
            return false;
        }
    }

    /**
     * Met à jour le statut d'une participation spécifique.
     * @param int $id L'ID de la participation.
     * @param string $status Le nouveau statut ('pending', 'approved', 'rejected').
     * @return bool Vrai si la mise à jour a réussi, Faux sinon.
     */
// models/ParticipationModel.php

// ... (à l'intérieur de la classe ParticipationModel)

    /**
     * Met à jour le statut d'une participation spécifique.
     * Utilise NOW() pour mettre à jour la date d'inscription, car 'updated_at' n'existe pas.
     */
    public function updateStatus(int $id, string $status): bool 
    {
        $allowedStatuses = ['pending', 'approved', 'rejected'];
        if (!in_array($status, $allowedStatuses, true)) {
            error_log("Tentative de statut invalide: " . $status);
            return false;
        }
        
        // REQUÊTE CORRIGÉE : Suppression de 'updated_at'
        // Nous mettons à jour 'date_inscription' pour marquer la dernière modification, 
        // sinon nous la laissons telle quelle. Choisissons de ne mettre à jour QUE le statut.
        $query = "UPDATE {$this->table} SET status = :status WHERE participation_id = :id";
        
        try {
            $stmt = $this->pdo->prepare($query);
            
            $success = $stmt->execute([
                ':status' => $status, 
                ':id' => $id
            ]);

            if (!$success || $stmt->rowCount() === 0) {
                 error_log("Erreur updateStatus: Requête exécutée mais aucune ligne affectée pour ID: {$id}.");
                 return false;
            }
            
            return true;
            
        } catch (\PDOException $e) { 
            error_log("Erreur updateStatus PDO DÉTAILLÉE: " . $e->getMessage());
            return false;
        }
    }

// ... (le reste du fichier)
    /**
     * Supprime une participation (méthode attendue par le contrôleur).
     * NOTE: Renommée de deleteById à delete pour correspondre à la convention
     * si votre contrôleur l'appelle avec `$this->participationModel->delete($id)`.
     */
    public function delete(int $id): bool {
        $query = "DELETE FROM {$this->table} WHERE participation_id = :id";
        try {
            $stmt = $this->pdo->prepare($query);
            return $stmt->execute([':id' => $id]);
        } catch (\PDOException $e) { 
            error_log("Erreur delete: " . $e->getMessage());
            return false;
        }
    }


    // =================================================================================
    // 2. VÉRIFICATIONS
    // =================================================================================

    public function userAlreadyParticipated(int $eventId, string $email, ?int $userId = null): bool {
        $query = "SELECT COUNT(*) FROM {$this->table} 
                    WHERE event_id = :event_id 
                    AND status != 'rejected'
                    AND (email_participant = :email OR user_id = :user_id)";

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([
                ':event_id' => $eventId,
                ':email' => $email,
                // Si $userId est null, PDO le gère comme NULL
                ':user_id' => $userId 
            ]);
            return (bool) $stmt->fetchColumn();

        } catch (\PDOException $e) { 
            error_log("Erreur de vérification double inscription: " . $e->getMessage());
            return true; // En cas d'erreur DB, on bloque par sécurité
        }
    }
    
    // =================================================================================
    // 3. COMPTAGE
    // =================================================================================

    public function countByEventId(int $eventId): int {
        $query = "SELECT COUNT(*) FROM {$this->table} WHERE event_id = :event_id AND status = 'approved'";
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute([':event_id' => $eventId]);
            return (int) $stmt->fetchColumn();
        } catch (\PDOException $e) { 
            error_log("Erreur countByEventId: " . $e->getMessage());
            return 0;
        }
    }

    public function countAllParticipants(): int {
        $query = "SELECT COUNT(*) FROM {$this->table}"; 
        try {
            return (int) $this->pdo->query($query)->fetchColumn();
        } catch (\PDOException $e) {
            error_log("Erreur countAllParticipants: " . $e->getMessage());
            return 0;
        }
    } 
    
    public function countPendingParticipations(): int {
        $query = "SELECT COUNT(*) FROM {$this->table} WHERE status = 'pending'";
        try {
            return (int) $this->pdo->query($query)->fetchColumn();
        } catch (\PDOException $e) { 
            error_log("Erreur countPendingParticipations: " . $e->getMessage());
            return 0;
        }
    }
    
    // =================================================================================
    // 4. RÉCUPÉRATION (GETTERS)
    // =================================================================================
   
    // Cette fonction est le corps de la récupération filtrée
    public function getParticipationsByStatus(string $filter = 'all'): array {
        $filter = trim(strtolower($filter));

        $validFilters = ['all', 'pending', 'approved', 'rejected'];
        if (!in_array($filter, $validFilters)) {
            $filter = 'all';
        }

        $sql = "
            SELECT 
                p.*, 
                e.nom_event, 
                e.date_event
            FROM 
                {$this->table} p
            LEFT JOIN 
                {$this->event_table} e ON p.event_id = e.event_id
        "; 

        $params = [];
        if ($filter !== 'all') {
            $sql .= " WHERE p.status = :status";
            $params[':status'] = $filter;
        }
        $sql .= " ORDER BY p.date_inscription DESC";

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) { 
            error_log("DB Error in getParticipationsByStatus: " . $e->getMessage());
            return [];
        }
    }

    // Le contrôleur appelle cette fonction
    public function getFilteredParticipations(string $filter = 'all'): array {
        return $this->getParticipationsByStatus($filter);
    }
    
    public function getParticipantsByEventId(int $eventId): array {
        $sql = "
            SELECT 
                participation_id, 
                nom_participant, 
                prenom_participant, 
                email_participant, 
                telephone_participant, 
                status 
            FROM 
                {$this->table} 
            WHERE 
                event_id = :event_id AND status = 'approved' 
            ORDER BY 
                nom_participant ASC";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':event_id', $eventId, \PDO::PARAM_INT); 
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) { 
            error_log("DB Error in getParticipantsByEventId: " . $e->getMessage());
            return [];
        }
    }

    public function getRecent(int $limit = 5): array {
        $query = "SELECT p.*, e.nom_event 
                    FROM {$this->table} p
                    LEFT JOIN {$this->event_table} e ON p.event_id = e.event_id 
                    ORDER BY p.date_inscription DESC
                    LIMIT :limit";
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT); 
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) { 
            error_log("Erreur getRecent (ParticipationModel): " . $e->getMessage());
            return [];
        }
    }
}