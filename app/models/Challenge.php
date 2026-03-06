<?php
require_once __DIR__ . '/../../config/database.php';

class Challenge {
    private $conn;
    private $table = 'challenges';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Récupère tous les défis avec le nom de l'auteur et le nombre de submissions
     * @return array Liste des défis
     */
    public function getAll() {
        $query = "SELECT c.*, u.username, 
                  (SELECT COUNT(*) FROM submissions WHERE challenge_id = c.id) as submissions_count 
                  FROM " . $this->table . " c 
                  JOIN users u ON c.user_id = u.id 
                  ORDER BY c.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère un défi par son ID
     * @param int $id L'ID du défi
     * @return array|false Les données du défi ou false si non trouvé
     */
    public function getById($id) {
        $query = "SELECT c.*, u.username 
                  FROM " . $this->table . " c 
                  JOIN users u ON c.user_id = u.id 
                  WHERE c.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     *  Récupère les défis d'un utilisateur spécifique
     * @param int $userId L'ID de l'utilisateur
     * @return array Liste des défis de l'utilisateur
     */
    public function getByUserId($userId) {
        $query = "SELECT c.*, 
                  (SELECT COUNT(*) FROM submissions WHERE challenge_id = c.id) as submissions_count,
                  (SELECT COUNT(*) FROM submissions WHERE challenge_id = c.id AND user_id != ?) as other_submissions_count
                  FROM " . $this->table . " c 
                  WHERE c.user_id = ? 
                  ORDER BY c.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupère les défis les plus populaires pour le classement
     * @return array Classement des défis
     */
    public function getRanking() {
        $query = "SELECT c.*, u.username, 
                  COUNT(DISTINCT s.id) as solutions,
                  COUNT(DISTINCT v.id) as votes
                  FROM " . $this->table . " c
                  JOIN users u ON c.user_id = u.id
                  LEFT JOIN submissions s ON c.id = s.challenge_id
                  LEFT JOIN votes v ON s.id = v.submission_id
                  GROUP BY c.id
                  ORDER BY solutions DESC, votes DESC
                  LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Créer un nouveau défi
     * @param int $userId ID de l'utilisateur créateur
     * @param string $title Titre du défi
     * @param string $description Description courte
     * @param string $problem_statement Énoncé du problème
     * @param string $examples Exemples
     * @param string $constraints Contraintes
     * @param string $category Catégorie du défi
     * @param string $difficulty Difficulté
     * @param int $points Points attribués
     * @param string|null $deadline Date limite
     * @param string|null $image Nom du fichier image
     * @return bool Succès ou échec
     */
    public function create($userId, $title, $description, $problem_statement, $examples, $constraints, $category, $difficulty, $points, $deadline = null, $image = null) {
        $query = "INSERT INTO " . $this->table . " 
                  (user_id, title, description, problem_statement, examples, constraints, category, difficulty, points, deadline, image) 
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        // Gérer le cas où deadline est vide
        $deadline = !empty($deadline) ? $deadline : null;
        
        return $stmt->execute([
            $userId, 
            $title, 
            $description, 
            $problem_statement, 
            $examples, 
            $constraints, 
            $category, 
            $difficulty, 
            $points, 
            $deadline, 
            $image
        ]);
    }

    /**
     * Mettre à jour un défi existant
     * @param int $id ID du défi à modifier
     * @param int $userId ID de l'utilisateur (pour vérification)
     * @param string $title Titre
     * @param string $description Description courte
     * @param string $problem_statement Énoncé
     * @param string $examples Exemples
     * @param string $constraints Contraintes
     * @param string $category Catégorie
     * @param string $difficulty Difficulté
     * @param int $points Points
     * @param string|null $deadline Date limite
     * @param string|null $image Image
     * @return bool Succès ou échec
     */
    public function update($id, $userId, $title, $description, $problem_statement, $examples, $constraints, $category, $difficulty, $points, $deadline = null, $image = null) {
        // Vérifier d'abord que l'utilisateur est bien le propriétaire
        $checkQuery = "SELECT user_id FROM " . $this->table . " WHERE id = ?";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute([$id]);
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if(!$result || $result['user_id'] != $userId) {
            return false; // L'utilisateur n'est pas le propriétaire
        }
        
        // Préparer la requête de mise à jour
        if($image) {
            // Avec mise à jour de l'image
            $query = "UPDATE " . $this->table . " 
                      SET title = ?, description = ?, problem_statement = ?, examples = ?, constraints = ?, 
                          category = ?, difficulty = ?, points = ?, deadline = ?, image = ? 
                      WHERE id = ? AND user_id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                $title, $description, $problem_statement, $examples, $constraints, 
                $category, $difficulty, $points, $deadline, $image, $id, $userId
            ]);
        } else {
            // Sans mise à jour de l'image (garder l'ancienne)
            $query = "UPDATE " . $this->table . " 
                      SET title = ?, description = ?, problem_statement = ?, examples = ?, constraints = ?, 
                          category = ?, difficulty = ?, points = ?, deadline = ? 
                      WHERE id = ? AND user_id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([
                $title, $description, $problem_statement, $examples, $constraints, 
                $category, $difficulty, $points, $deadline, $id, $userId
            ]);
        }
    }

    /**
     * Supprimer un défi
     * @param int $id ID du défi à supprimer
     * @param int $userId ID de l'utilisateur (pour vérification)
     * @return bool Succès ou échec
     */
    public function delete($id, $userId) {
        // Vérifier que l'utilisateur est bien le propriétaire
        $checkQuery = "SELECT user_id FROM " . $this->table . " WHERE id = ?";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute([$id]);
        $result = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if(!$result || $result['user_id'] != $userId) {
            return false; // L'utilisateur n'est pas le propriétaire
        }
        
        // Supprimer le défi
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    /**
     * Rechercher des défis avec filtres
     * @param string $keyword Mot-clé
     * @param string $category Catégorie
     * @param string $difficulty Difficulté
     * @param string $sort Type de tri
     * @return array Résultats
     */
    public function search($keyword = '', $category = '', $difficulty = '', $sort = 'recent') {
        $sql = "SELECT c.*, u.username, 
                (SELECT COUNT(*) FROM submissions WHERE challenge_id = c.id) as submissions_count 
                FROM " . $this->table . " c 
                JOIN users u ON c.user_id = u.id 
                WHERE 1=1";
        
        $params = [];
        
        // Filtre par mot-clé
        if(!empty($keyword)) {
            $sql .= " AND (c.title LIKE ? OR c.description LIKE ?)";
            $params[] = "%$keyword%";
            $params[] = "%$keyword%";
        }
        
        // Filtre par catégorie
        if(!empty($category)) {
            $sql .= " AND c.category = ?";
            $params[] = $category;
        }
        
        // Filtre par difficulté
        if(!empty($difficulty)) {
            $sql .= " AND c.difficulty = ?";
            $params[] = $difficulty;
        }
        
        // Tri
        if($sort == 'popular') {
            $sql .= " ORDER BY submissions_count DESC, c.created_at DESC";
        } else {
            $sql .= " ORDER BY c.created_at DESC";
        }
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Compter le nombre total de défis
     * @return int Nombre total
     */
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    /**
     * Vérifier si un utilisateur est le propriétaire d'un défi
     * @param int $challengeId ID du défi
     * @param int $userId ID de l'utilisateur
     * @return bool True si propriétaire
     */
    public function isOwner($challengeId, $userId) {
        $query = "SELECT id FROM " . $this->table . " WHERE id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$challengeId, $userId]);
        return $stmt->rowCount() > 0;
    }

    /**
     * Récupérer les défis récents (pour la page d'accueil)
     * @param int $limit Nombre de défis
     * @return array Défis récents
     */
    public function getRecent($limit = 6) {
        $query = "SELECT c.*, u.username, 
                  (SELECT COUNT(*) FROM submissions WHERE challenge_id = c.id) as submissions_count 
                  FROM " . $this->table . " c 
                  JOIN users u ON c.user_id = u.id 
                  ORDER BY c.created_at DESC 
                  LIMIT ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$limit]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer les statistiques des défis
     * @return array Statistiques
     */
    public function getStats() {
        $stats = [];
        
        // Total des défis
        $query1 = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt1 = $this->conn->prepare($query1);
        $stmt1->execute();
        $stats['total'] = $stmt1->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Défis par catégorie
        $query2 = "SELECT category, COUNT(*) as count FROM " . $this->table . " GROUP BY category";
        $stmt2 = $this->conn->prepare($query2);
        $stmt2->execute();
        $stats['by_category'] = $stmt2->fetchAll(PDO::FETCH_ASSOC);
        
        // Défis par difficulté
        $query3 = "SELECT difficulty, COUNT(*) as count FROM " . $this->table . " GROUP BY difficulty";
        $stmt3 = $this->conn->prepare($query3);
        $stmt3->execute();
        $stats['by_difficulty'] = $stmt3->fetchAll(PDO::FETCH_ASSOC);
        
        return $stats;
    }
}
?>