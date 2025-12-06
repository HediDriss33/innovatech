<?php
declare(strict_types=1);

class SponsorModel {
    
    private PDO $pdo;
    private string $table = 'sponsors'; 
    private string $joinTable = 'event_sponsor'; 

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }
    public function countAllSponsors(): int {
        return $this->countAll();
    }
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
    public function countActiveSponsors(): int {
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table} WHERE statut = 'Actif'"); 
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::countActiveSponsors: " . $e->getMessage());
            return 0;
        }
    }
    public function create(array $data): bool {
        try {
            $query = "INSERT INTO {$this->table} (nom_sponsor, montant_sponsor, logo_path, site_web, contact_email) 
                      VALUES (:nom_sponsor, :montant_sponsor, :logo_path, :site_web, :contact_email)";
            $stmt = $this->pdo->prepare($query); 
            return $stmt->execute([
                ':nom_sponsor' => $data['nom_sponsor'],
                ':montant_sponsor' => $data['montant_sponsor'] ?? 0, 
                ':logo_path' => $data['logo_path'] ?? null,
                ':site_web' => $data['site_web'] ?? null,
                ':contact_email' => $data['contact_email'] ?? null
            ]);
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::create: " . $e->getMessage());
            return false;
        }
    }

    public function update(array $data): bool {
        try {
            $query = "UPDATE {$this->table} SET nom_sponsor = :nom_sponsor, montant_sponsor = :montant_sponsor, logo_path = :logo_path, site_web = :site_web, contact_email = :contact_email
                      WHERE sponsor_id = :id";
            $stmt = $this->pdo->prepare($query); 
            return $stmt->execute([
                ':id' => $data['sponsor_id'],
                ':nom_sponsor' => $data['nom_sponsor'],
                ':montant_sponsor' => $data['montant_sponsor'] ?? 0, 
                ':logo_path' => $data['logo_path'] ?? null,
                ':site_web' => $data['site_web'] ?? null,
                ':contact_email' => $data['contact_email'] ?? null
            ]);
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::update: " . $e->getMessage());
            return false;
        }
    }
    
    public function delete(int $id): bool {
        try {
            $this->clearAssociationsById($id); 
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE sponsor_id = :id"); 
            return $stmt->execute([':id' => $id]); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::delete: " . $e->getMessage());
            return false;
        }
    }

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
    public function getSponsorsByEvent(int $eventId): array {
        try {
            $query = "SELECT s.* FROM {$this->table} s
                      INNER JOIN {$this->joinTable} es ON s.sponsor_id = es.sponsor_id
                      WHERE es.event_id = :event_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':event_id', $eventId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::getSponsorsByEvent: " . $e->getMessage());
            return [];
        }
    }
    public function getAssociatedSponsorIds(int $eventId): array {
        try {
            $query = "SELECT sponsor_id FROM {$this->joinTable} WHERE event_id = :event_id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':event_id', $eventId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN) ?: []; 
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::getAssociatedSponsorIds: " . $e->getMessage());
            return [];
        }
    }
    public function clearAssociationsById(int $sponsorId): bool {
        try {
            $stmt = $this->pdo->prepare("DELETE FROM {$this->joinTable} WHERE sponsor_id = :sponsor_id");
            return $stmt->execute([':sponsor_id' => $sponsorId]);
        } catch (PDOException $e) {
            error_log("Erreur PDO - SponsorModel::clearAssociationsById: " . $e->getMessage());
            return false;
        }
    }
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
            error_log("PDO Error in associateEvent: " . $e->getMessage()); 
            return false;
        }
    }
}