<?php
declare(strict_types=1);

class SponsorModel {
    
    private PDO $pdo;
    private string $table = 'sponsors'; 
    private string $joinTable = 'event_sponsor'; 

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); 
    }
    
    // ------------------------------------
    // --- CRUD (Create, Read, Update, Delete) ---
    // ------------------------------------
    
    public function create(array $data): bool {
        try {
            $query = "INSERT INTO {$this->table} (nom_sponsor, montant_sponsor, site_web) 
                      VALUES (:nom_sponsor, :montant_sponsor, :site_web)";
            $stmt = $this->pdo->prepare($query); 
            
            return $stmt->execute([
                ':nom_sponsor' => $data['nom_sponsor'],
                ':montant_sponsor' => $data['montant_sponsor'] ?? 0.0, 
                ':site_web' => $data['site_web']
            ]);
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::create: " . $e->getMessage());
            return false;
        }
    }

    public function update(array $data): bool {
        try {
            $query = "UPDATE {$this->table} SET 
                          nom_sponsor = :nom_sponsor, 
                          montant_sponsor = :montant_sponsor, 
                          site_web = :site_web
                      WHERE sponsor_id = :id";
            $stmt = $this->pdo->prepare($query); 
            
            return $stmt->execute([
                ':id' => $data['sponsor_id'],
                ':nom_sponsor' => $data['nom_sponsor'],
                ':montant_sponsor' => $data['montant_sponsor'] ?? 0.0, 
                ':site_web' => $data['site_web']
            ]);
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::update: " . $e->getMessage());
            return false;
        }
    }
    
    public function delete(int $id): bool {
        try {
            // Suppression des associations liées avant de supprimer le sponsor
            $this->pdo->beginTransaction();
            $stmt_join = $this->pdo->prepare("DELETE FROM {$this->joinTable} WHERE sponsor_id = :id");
            $stmt_join->execute([':id' => $id]);
            
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE sponsor_id = :id"); 
            $result = $stmt->execute([':id' => $id]); 
            $this->pdo->commit();
            return $result;
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            error_log("Erreur PDO - SponsorModel::delete: " . $e->getMessage());
            return false;
        }
    }

    // ------------------------------------
    // --- Récupération des données ---
    // ------------------------------------
    
    public function getAll(): array {
        try {
            $query = "SELECT sponsor_id, nom_sponsor, montant_sponsor, site_web FROM {$this->table} ORDER BY nom_sponsor ASC";
            $stmt = $this->pdo->query($query);
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::getAll: " . $e->getMessage());
            return [];
        }
    }
    
    public function getById(int $id): ?array {
        try {
            $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE sponsor_id = :id");
            $stmt->execute([':id' => $id]);
            return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::getById: " . $e->getMessage());
            return null;
        }
    }
    
    // ------------------------------------
    // --- Logique d'Association (Pivot) ---
    // ------------------------------------
    
    /**
     * Récupère les IDs des sponsors associés à un événement.
     * @param int $eventId L'ID de l'événement.
     * @return array Liste des IDs de sponsors (en tant que chaînes de caractères).
     */
    public function getAssociatedSponsorIds(int $eventId): array {
        try {
            $query = "SELECT sponsor_id FROM {$this->joinTable} WHERE event_id = :event_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':event_id', $eventId, PDO::PARAM_INT);
            $stmt->execute();
            
            $results = $stmt->fetchAll(PDO::FETCH_COLUMN) ?: []; 
            
            // Conversion en string pour la comparaison stricte (in_array(..., true)) dans la vue
            return array_map('strval', $results);
            
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::getAssociatedSponsorIds: " . $e->getMessage());
            return [];
        }
    }
    
    /**
     * Met à jour l'ensemble des sponsors associés à un événement donné.
     * Utilise une transaction pour garantir l'intégrité : efface tout, puis insère les nouveaux.
     * @param int $eventId L'ID de l'événement.
     * @param array $newSponsorIds Les IDs des sponsors à associer (entiers).
     * @return bool Succès de l'opération.
     */
    public function updateEventSponsors(int $eventId, array $newSponsorIds): bool {
        error_log("DEBUG: Début de updateEventSponsors pour Event ID: " . $eventId);
        error_log("DEBUG: Sponsors ID reçus: " . print_r($newSponsorIds, true));
    
        try {
            $this->pdo->beginTransaction();
    
            // 1. Suppression des anciennes associations
            $this->clearAssociationsByEvent($eventId);
    
            // 2. Insertion des nouvelles associations
            if (!empty($newSponsorIds)) {
    
                $sql = "INSERT INTO {$this->joinTable} (event_id, sponsor_id) 
                        VALUES (:event_id, :sponsor_id)";
                $stmt = $this->pdo->prepare($sql);
    
                foreach ($newSponsorIds as $sponsorId) {
                    $stmt->execute([
                        ':event_id'   => $eventId,
                        ':sponsor_id' => $sponsorId
                    ]);
                }
    
                error_log("DEBUG: Insertion de " . count($newSponsorIds) . " associations.");
            } else {
                error_log("DEBUG: Aucun sponsor sélectionné.");
            }
    
            $this->pdo->commit();
            return true;
    
        } catch (Exception $e) {
            $this->pdo->rollBack();
            error_log("ERROR in updateEventSponsors: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Supprime toutes les associations sponsor-événement pour un événement donné.
     */
    public function clearAssociationsByEvent(int $eventId): bool {
        try {
            $sql = "DELETE FROM {$this->joinTable} WHERE event_id = :event_id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':event_id' => $eventId]);
        } catch (PDOException $e) {
            error_log("PDO Error in clearAssociationsByEvent: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Associe un sponsor spécifique à un événement spécifique (méthode de base).
     */
    public function associateEvent(int $sponsorId, int $eventId): bool {
        try {
            $sql = "INSERT INTO {$this->joinTable} (sponsor_id, event_id) 
                     VALUES (:sponsor_id, :event_id)";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':sponsor_id' => $sponsorId, 
                ':event_id' => $eventId 
            ]);
            
        } catch (PDOException $e) {
            // Lancer une exception plus descriptive si nécessaire, ou retourner false
            error_log("Erreur PDO - SponsorModel::associateEvent: " . $e->getMessage());
            return false;
        }
    }

    // ------------------------------------
    // --- Compteurs et Vérifications ---
    // ------------------------------------

    public function countAll(): int {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table}");
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::countAll: " . $e->getMessage());
            return 0;
        }
    }
    
    /**
     * Alias de countAll() pour la compatibilité avec d'autres contrôleurs.
     */
    public function countAllSponsors(): int {
        return $this->countAll();
    }
    
    public function sponsorExists(int $id): bool {
        try {
            $stmt = $this->pdo->prepare("SELECT 1 FROM {$this->table} WHERE sponsor_id = :id");
            $stmt->execute([':id' => $id]);
            return (bool)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::sponsorExists: " . $e->getMessage());
            return false;
        }
    }
}