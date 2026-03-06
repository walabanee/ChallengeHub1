<?php

require_once __DIR__ . '/../../config/database.php';

class Submission {
    private $conn;
    private $table = 'submissions';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Créer une nouvelle soumission
     */
    public function create($challengeId, $userId, $code, $language, $explanation, $github = null, $demo = null) {
        $query = "INSERT INTO " . $this->table . " 
                  (challenge_id, user_id, code, language, explanation, github_repo, demo_link) 
                  VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$challengeId, $userId, $code, $language, $explanation, $github, $demo]);
    }

    /**
     * Récupérer toutes les soumissions d'un défi
     */
    public function getByChallengeId($challengeId) {
        $query = "SELECT s.*, u.username, u.avatar,
                  (SELECT COUNT(*) FROM votes WHERE submission_id = s.id) as votes_count,
                  (SELECT COUNT(*) FROM comments WHERE submission_id = s.id) as comments_count
                  FROM " . $this->table . " s 
                  JOIN users u ON s.user_id = u.id 
                  WHERE s.challenge_id = ? 
                  ORDER BY votes_count DESC, s.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$challengeId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Récupérer une soumission par son ID
     */
    public function getById($id) {
        $query = "SELECT s.*, u.username, u.avatar, c.title as challenge_title, c.user_id as challenge_author_id
                  FROM " . $this->table . " s 
                  JOIN users u ON s.user_id = u.id 
                  JOIN challenges c ON s.challenge_id = c.id 
                  WHERE s.id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Mettre à jour une soumission
     */
    public function update($id, $userId, $code, $language, $explanation, $github = null, $demo = null) {
        $query = "UPDATE " . $this->table . " 
                  SET code = ?, language = ?, explanation = ?, github_repo = ?, demo_link = ? 
                  WHERE id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$code, $language, $explanation, $github, $demo, $id, $userId]);
    }

    /**
     * Supprimer une soumission
     */
    public function delete($id, $userId) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id, $userId]);
    }

    /**
     * Vérifier si un utilisateur a déjà soumis pour ce défi
     */
    public function hasUserSubmitted($challengeId, $userId) {
        $query = "SELECT id FROM " . $this->table . " WHERE challenge_id = ? AND user_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$challengeId, $userId]);
        return $stmt->fetch() ? true : false;
    }

    /**
     * Compter le nombre de soumissions pour un défi
     */
    public function countByChallenge($challengeId) {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE challenge_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$challengeId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    /**
     * Récupérer les soumissions d'un utilisateur
     */
    public function getByUserId($userId) {
        $query = "SELECT s.*, c.title as challenge_title
                  FROM " . $this->table . " s
                  JOIN challenges c ON s.challenge_id = c.id
                  WHERE s.user_id = ?
                  ORDER BY s.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>