<?php
require_once __DIR__ . '/../../config/database.php';

class Vote {
    private $conn;
    private $table = 'votes';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Vérifier si un utilisateur a déjà voté pour une soumission
     */
    public function hasVoted($submissionId, $userId) {
        $query = "SELECT id FROM " . $this->table . " WHERE submission_id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$submissionId, $userId]);
        return $stmt->fetch() ? true : false;
    }

    /**
     * Ajouter un vote
     */
    public function add($submissionId, $userId) {
        // Vérifier d'abord si l'utilisateur n'a pas déjà voté
        if($this->hasVoted($submissionId, $userId)) {
            return false;
        }

        $query = "INSERT INTO " . $this->table . " (submission_id, user_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$submissionId, $userId]);
    }

    /**
     * Retirer un vote
     */
    public function remove($submissionId, $userId) {
        $query = "DELETE FROM " . $this->table . " WHERE submission_id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$submissionId, $userId]);
    }

    /**
     * Compter le nombre de votes pour une soumission
     */
    public function count($submissionId) {
        $query = "SELECT COUNT(*) as count FROM " . $this->table . " WHERE submission_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$submissionId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['count'];
    }
}
?>