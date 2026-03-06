<?php

require_once __DIR__ . '/../../config/database.php';

class User {
    private $conn;
    private $table = 'users';

    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * Inscription d'un nouvel utilisateur
     */
    public function register($username, $email, $password) {
        // Vérifier si l'email existe déjà
        $checkQuery = "SELECT id FROM " . $this->table . " WHERE email = ?";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute([$email]);
        
        if($checkStmt->rowCount() > 0) {
            return false; // Email déjà utilisé
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO " . $this->table . " (username, email, password) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        
        if($stmt->execute([$username, $email, $hashed_password])) {
            return true;
        }
        return false;
    }

    /**
     * Connexion utilisateur
     */
    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        
        if($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if(password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;
    }

    /**
     * Récupérer un utilisateur par son ID
     */
    public function getById($id) {
        $query = "SELECT id, username, email, avatar, bio, github, skills, score, role, created_at 
                  FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     *  Mettre à jour le profil utilisateur 
     */
    public function update($id, $username, $email, $bio, $github, $skills, $avatar = null) {
        // Vérifier si l'email est déjà utilisé par un autre utilisateur
        $checkQuery = "SELECT id FROM " . $this->table . " WHERE email = ? AND id != ?";
        $checkStmt = $this->conn->prepare($checkQuery);
        $checkStmt->execute([$email, $id]);
        
        if($checkStmt->rowCount() > 0) {
            return false; // Email déjà utilisé par quelqu'un d'autre
        }

        if($avatar) {
            // Mise à jour avec avatar
            $query = "UPDATE " . $this->table . " 
                      SET username = ?, email = ?, bio = ?, github = ?, skills = ?, avatar = ? 
                      WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$username, $email, $bio, $github, $skills, $avatar, $id]);
        } else {
            // Mise à jour sans avatar
            $query = "UPDATE " . $this->table . " 
                      SET username = ?, email = ?, bio = ?, github = ?, skills = ? 
                      WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            return $stmt->execute([$username, $email, $bio, $github, $skills, $id]);
        }
    }

    /**
     *  Mettre à jour uniquement l'avatar
     */
    public function updateAvatar($id, $avatar) {
        $query = "UPDATE " . $this->table . " SET avatar = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$avatar, $id]);
    }

    /**
     *  Mettre à jour le mot de passe
     */
    public function updatePassword($id, $hashed_password) {
        $query = "UPDATE " . $this->table . " SET password = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$hashed_password, $id]);
    }

    /**
     *  Supprimer un utilisateur
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$id]);
    }

    /**
     *  Récupérer tous les utilisateurs (pour admin)
     */
    public function getAll($limit = 50, $offset = 0) {
        $query = "SELECT id, username, email, avatar, bio, github, skills, score, role, created_at 
                  FROM " . $this->table . " 
                  ORDER BY created_at DESC 
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     *  Compter le nombre total d'utilisateurs
     */
    public function countAll() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'];
    }

    /**
     *  Récupérer le classement des utilisateurs par score
     */
    public function getRanking($limit = 10) {
        $query = "SELECT id, username, avatar, score, 
                  (SELECT COUNT(*) FROM challenges WHERE user_id = users.id) as challenges_count,
                  (SELECT COUNT(*) FROM submissions WHERE user_id = users.id) as submissions_count
                  FROM " . $this->table . " 
                  WHERE role != 'admin'
                  ORDER BY score DESC 
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     *  Rechercher des utilisateurs
     */
    public function search($keyword, $limit = 20) {
        $searchTerm = "%$keyword%";
        
        $query = "SELECT id, username, avatar, bio, skills, score 
                  FROM " . $this->table . " 
                  WHERE username LIKE ? OR bio LIKE ? OR skills LIKE ? 
                  ORDER BY score DESC 
                  LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     *  Récupérer les statistiques d'un utilisateur
     */
    public function getStats($userId) {
        $stats = [];
        
        $query1 = "SELECT COUNT(*) as total FROM challenges WHERE user_id = ?";
        $stmt1 = $this->conn->prepare($query1);
        $stmt1->execute([$userId]);
        $stats['challenges'] = $stmt1->fetch(PDO::FETCH_ASSOC)['total'];
        
        $query2 = "SELECT COUNT(*) as total FROM submissions WHERE user_id = ?";
        $stmt2 = $this->conn->prepare($query2);
        $stmt2->execute([$userId]);
        $stats['submissions'] = $stmt2->fetch(PDO::FETCH_ASSOC)['total'];
        
        $query3 = "SELECT COUNT(*) as total FROM comments WHERE user_id = ?";
        $stmt3 = $this->conn->prepare($query3);
        $stmt3->execute([$userId]);
        $stats['comments'] = $stmt3->fetch(PDO::FETCH_ASSOC)['total'];
        
        return $stats;
    }

    /**
     *  Vérifier si un email existe déjà
     */
    public function emailExists($email, $excludeId = null) {
        if($excludeId) {
            $query = "SELECT id FROM " . $this->table . " WHERE email = ? AND id != ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$email, $excludeId]);
        } else {
            $query = "SELECT id FROM " . $this->table . " WHERE email = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->execute([$email]);
        }
        return $stmt->rowCount() > 0;
    }

    /**
     *  Promouvoir un utilisateur en admin
     */
    public function setAdmin($id, $isAdmin = true) {
        $role = $isAdmin ? 'admin' : 'user';
        $query = "UPDATE " . $this->table . " SET role = ? WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$role, $id]);
    }
}
?>