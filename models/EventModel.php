<?php
declare(strict_types=1);
namespace models;

use \PDO;
use \PDOException;
use \DateTime; 

class EventModel { 
    
    private PDO $pdo;
    private string $table = 'events'; 
    private string $participation_table = 'participation'; 
    private string $favoris_table = 'favoris'; 
    private string $user_table = 'users'; 

    public function __construct(PDO $pdo) { 
        $this->pdo = $pdo; 
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }
    
    // --- 1. Méthode pour l'index Front-end (Filtres) ---
    public function getAllEvents(array $filters = [], ?int $userId = null): array {
        $where = [];
        $params = [];
        $joinUser = '';
        
        // --- Construction de la clause WHERE ---
        if (!empty($filters['keyword'])) {
            $keyword = "%" . $filters['keyword'] . "%";
            $where[] = "(e.nom_event LIKE :keyword OR e.description_event LIKE :keyword)";
            $params[':keyword'] = $keyword;
        }

        if (!empty($filters['category']) && $filters['category'] !== 'all') {
            $where[] = "e.category = :category";
            $params[':category'] = $filters['category'];
        }

        if (!empty($filters['price_range'])) {
            if ($filters['price_range'] === 'free') {
                $where[] = "e.price = 0 OR e.price IS NULL";
            } elseif ($filters['price_range'] === 'paid') {
                $where[] = "e.price > 0";
            }
        }
        
        if (!empty($filters['date_min'])) {
            $where[] = "e.date_event >= :date_min";
            $params[':date_min'] = $filters['date_min'] . ' 00:00:00';
        }

        if (!empty($filters['date_max'])) {
            $where[] = "e.date_event <= :date_max";
            $params[':date_max'] = $filters['date_max'] . ' 23:59:59';
        }

        // Par défaut, n'afficher que les événements à venir ou ceux qui sont très récents (FRONT-END)
        $where[] = "e.date_event >= DATE_SUB(NOW(), INTERVAL 1 DAY)"; 
        
        // --- Construction de la jointure utilisateur (pour favoris/participation) ---
        $selectUserStatus = 'NULL AS is_favorited, NULL AS user_participation_status';

        if ($userId !== null) {
            $selectUserStatus = "
                IF(f.user_id IS NOT NULL, TRUE, FALSE) AS is_favorited,
                p_user.status AS user_participation_status
            ";
            $joinUser .= " LEFT JOIN {$this->favoris_table} f ON e.event_id = f.event_id AND f.user_id = :user_id";
            $joinUser .= " LEFT JOIN {$this->participation_table} p_user ON e.event_id = p_user.event_id AND p_user.user_id = :user_id";
            $params[':user_id'] = $userId;
        }
        
        $whereClause = !empty($where) ? "WHERE " . implode(' AND ', $where) : "";

        // --- Construction de la requête finale ---
        $query = "
            SELECT 
                e.*, 
                {$selectUserStatus},
                COALESCE(p_count.participation_count, 0) AS participation_count
            FROM {$this->table} e
            LEFT JOIN (
                SELECT event_id, COUNT(participation_id) AS participation_count
                FROM {$this->participation_table} 
                WHERE status = 'approved' 
                GROUP BY event_id
            ) p_count ON e.event_id = p_count.event_id
            
            {$joinUser}
            
            {$whereClause}
            
            ORDER BY e.date_event ASC
        ";
        
        try {
            $stmt = $this->pdo->prepare($query);
            
            foreach ($params as $key => $value) {
                $type = ($key === ':user_id' && $userId !== null) ? PDO::PARAM_INT : PDO::PARAM_STR;
                $stmt->bindValue($key, $value, $type);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
            
        } catch (PDOException $e) {
            error_log("Database Error in getAllEvents: " . $e->getMessage());
            return [];
        }
    }
    
    // --- 2. Méthode pour l'index d'administration (Liste complète) ---
    /**
     * Récupère TOUS les événements avec le compte de participants approuvés, pour la page de gestion admin.
     */
    public function getAllEventsWithParticipationCount(int $limit = 0): array {
        
        $limitSql = ($limit > 0) ? "LIMIT :limit" : "";
        
        // Pas de clause WHERE pour l'Admin, on veut TOUT voir.
        $whereClause = ""; 
        $orderBy = "DESC"; 

        try {
            $query = "
                SELECT 
                    e.*, 
                    COALESCE(p_count.participation_count, 0) AS participation_count
                FROM {$this->table} e
                LEFT JOIN (
                    SELECT event_id, COUNT(participation_id) AS participation_count
                    FROM {$this->participation_table} 
                    WHERE status = 'approved' 
                    GROUP BY event_id
                ) p_count ON e.event_id = p_count.event_id
                
                {$whereClause}
                
                ORDER BY e.date_event {$orderBy}
                {$limitSql}
            ";
            
            $stmt = $this->pdo->prepare($query);
            if ($limit > 0) {
                $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            }
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Database Error in getAllEventsWithParticipationCount (Admin Index): " . $e->getMessage());
            return [];
        }
    }
    
    // --- 3. Méthode pour le Dashboard (Événements Récents) ---
    /**
     * Récupère les N événements à venir.
     */
    public function getRecent(int $limit = 5): array {
        
        // 1. Requête principale: Événements à venir
        $query = "
            SELECT 
                e.*, 
                COALESCE(SUM(CASE WHEN p.status = 'approved' THEN 1 ELSE 0 END), 0) as participation_count
            FROM 
                {$this->table} e
            LEFT JOIN 
                {$this->participation_table} p ON e.event_id = p.event_id
            WHERE 
                e.date_event >= DATE(NOW()) -- Filtre strict pour le futur
            GROUP BY 
                e.event_id
            ORDER BY 
                e.date_event ASC -- Du plus proche au plus lointain
            LIMIT :limit
        ";

        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->execute();
            $results = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            if (count($results) > 0) {
                return $results;
            }

        } catch (\PDOException $e) {
            error_log("Erreur dans EventModel::getRecent (Future Query): " . $e->getMessage());
        }

        // 2. Requête de repli (Fallback) : Les plus récents (même passés)
        $fallback_query = "
            SELECT 
                e.*, 
                COALESCE(SUM(CASE WHEN p.status = 'approved' THEN 1 ELSE 0 END), 0) as participation_count
            FROM 
                {$this->table} e
            LEFT JOIN 
                {$this->participation_table} p ON e.event_id = p.event_id
            GROUP BY 
                e.event_id
            ORDER BY 
                e.date_event DESC
            LIMIT :limit
        ";
        
        try {
            $stmt = $this->pdo->prepare($fallback_query);
            $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (\PDOException $e) {
            error_log("Erreur dans EventModel::getRecent (Fallback Query): " . $e->getMessage());
            return [];
        }
    }
    
    // --- 4. Méthodes CRUD Standard et Utils ---

    public function getById(int $id): array|bool { 
        try {
            $query = "
                SELECT 
                    e.*,
                    COALESCE(p_count.participation_count, 0) AS participation_count
                FROM {$this->table} e
                LEFT JOIN (
                    SELECT event_id, COUNT(participation_id) AS participation_count
                    FROM {$this->participation_table} 
                    WHERE status = 'approved' 
                    GROUP BY event_id
                ) p_count ON e.event_id = p_count.event_id
                WHERE e.event_id = :id
            ";
            $stmt = $this->pdo->prepare($query); 
            $stmt->execute([':id' => $id]); 
            return $stmt->fetch(PDO::FETCH_ASSOC); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::getById: " . $e->getMessage());
            return false;
        }
    }
    
    public function create(array $data): bool {
        $query = "INSERT INTO {$this->table} (nom_event, description_event, date_event, lieu, image_path, max_participants, category, price) 
                  VALUES (:nom_event, :description_event, :date_event, :lieu, :image_path, :max_participants, :category, :price)";
        
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->bindValue(':nom_event', $data['nom_event'], PDO::PARAM_STR); 
            $stmt->bindValue(':description_event', $data['description_event'] ?? null, PDO::PARAM_STR); 
            $stmt->bindValue(':date_event', $data['date_event'], PDO::PARAM_STR); 
            $stmt->bindValue(':lieu', $data['lieu'], PDO::PARAM_STR);
            $stmt->bindValue(':image_path', $data['image_path'] ?? null, PDO::PARAM_STR); 
            $stmt->bindValue(':max_participants', $data['max_participants'] ?? 0, PDO::PARAM_INT);
            $stmt->bindValue(':category', $data['category'] ?? 'Général', PDO::PARAM_STR); 
            $stmt->bindValue(':price', $data['price'] ?? 0.0, PDO::PARAM_STR); 
            
            return $stmt->execute(); 
        } catch (PDOException $e) {
            error_log("ERREUR SQL FATALE lors de la création d'événement: " . $e->getMessage());
            return false; 
        }
    }
    
    public function update(array $data): bool {
        try {
            $query = "UPDATE {$this->table}
                      SET nom_event = :nom_event, 
                          description_event = :description_event, 
                          date_event = :date_event, 
                          lieu = :lieu, 
                          image_path = :image_path, 
                          max_participants = :max_participants,
                          category = :category, 
                          price = :price
                      WHERE event_id = :event_id";
            
            $stmt = $this->pdo->prepare($query);
            
            return $stmt->execute([
                ':nom_event' => $data['nom_event'],
                ':description_event' => $data['description_event'] ?? '',
                ':date_event' => $data['date_event'],
                ':lieu' => $data['lieu'] ?? null,
                ':image_path' => $data['image_path'] ?? null,
                ':max_participants' => $data['max_participants'] ?? 0, 
                ':category' => $data['category'] ?? 'Général',
                ':price' => $data['price'] ?? 0.0,
                ':event_id' => $data['event_id']
            ]);
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::update: " . $e->getMessage());
            return false;
        }
    }
    
    public function delete(int $id): bool { 
        try {
            // Note: Si vous avez des contraintes de clé étrangère (FK) sur les tables 'participation' ou 'favoris', 
            // vous devrez gérer la suppression en cascade ou supprimer d'abord les lignes liées.
            $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE event_id = :id");
            return $stmt->execute([':id' => $id]); 
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::delete: " . $e->getMessage());
            return false;
        }
    }

    public function countApprovedParticipantsForEvent(int $event_id): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->participation_table} WHERE event_id = :event_id AND status = 'approved'";
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':event_id' => $event_id]);
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Error in countApprovedParticipantsForEvent: " . $e->getMessage());
            return -1; 
        }
    }
    
    public function getDistinctCategories(): array
    {
        $query = "SELECT DISTINCT category FROM {$this->table} WHERE category IS NOT NULL AND category != '' ORDER BY category ASC";
        
        try {
            $stmt = $this->pdo->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_COLUMN) ?: []; 
        } catch (\PDOException $e) {
            error_log("Database Error in getDistinctCategories: " . $e->getMessage());
            return []; 
        }
    }
    
    public function countAllEvents(): int { 
        try {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table}"); 
            $stmt->execute();
            return (int)$stmt->fetchColumn();
        } catch (PDOException $e) {
            error_log("Erreur PDO - EventModel::countAllEvents: " . $e->getMessage());
            return 0;
        }
    }
}