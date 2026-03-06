<?php
require_once __DIR__ . '/../../config/database.php';

class Comment {
    private $conn;
    private $table = 'comments';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Créer un nouveau commentaire
     */
    public function create($submissionId, $userId, $content) {
        $query = "INSERT INTO " . $this->table . " (submission_id, user_id, content) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$submissionId, $userId, $content]);
    }

    /**
     * Récupérer tous les commentaires d'une soumission
     */
    public function getBySubmissionId($submissionId) {
        $query = "SELECT c.*, u.username, u.avatar 
                  FROM " . $this->table . " c 
                  JOIN users u ON c.user_id = u.id 
                  WHERE c.submission_id = ? 
                  ORDER BY c.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$submissionId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer un commentaire par son ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Supprimer un commentaire
     */
    public function delete($id, $userId) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id, $userId]);
    }

    /**
     * Compter le nombre de commentaires pour une soumission
     */
    public function countBySubmission($submissionId) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE submission_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$submissionId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }
}
?>