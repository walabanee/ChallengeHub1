<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Challenge.php';
require_once __DIR__ . '/../models/Submission.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../../config/database.php';

class AdminController {
    private $userModel;
    private $challengeModel;
    private $submissionModel;
    private $commentModel;
    private $db;

    public function __construct() {
        // Vérifier si l'utilisateur est admin
        if(!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') != 'admin') {
            header('Location: ' . BASE_URL . '/public/index.php?action=home');
            exit();
        }

        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new User($this->db);
        $this->challengeModel = new Challenge();
        $this->submissionModel = new Submission($this->db);
        $this->commentModel = new Comment($this->db);
    }

    
    //   Tableau de bord principal
     
    public function dashboard() {
        // Statistiques générales
        $stats = [
            'users' => $this->getUserStats(),
            'challenges' => $this->getChallengeStats(),
            'submissions' => $this->getSubmissionStats(),
            'comments' => $this->getCommentStats(),
            'votes' => $this->getVoteStats()
        ];

        // Dernières activités
        $recentActivities = $this->getRecentActivities();

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    
    //   Gestion des utilisateurs
     
    public function users() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $users = $this->userModel->getAll($limit, $offset);
        $totalUsers = $this->userModel->countAll();
        $totalPages = ceil($totalUsers / $limit);

        require_once __DIR__ . '/../views/admin/users.php';
    }

    //   Modifier un utilisateur (admin)
    public function editUser($id) {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'] ?? '';
            $email = $_POST['email'] ?? '';
            $role = $_POST['role'] ?? 'user';
            
            $query = "UPDATE users SET username = ?, email = ?, role = ? WHERE id = ?";
            $stmt = $this->db->prepare($query);
            $stmt->execute([$username, $email, $role, $id]);
            
            $_SESSION['success'] = "Utilisateur modifié avec succès";
            header('Location: ' . BASE_URL . '/public/index.php?action=admin-users');
            exit();
        }

        $user = $this->userModel->getById($id);
        require_once __DIR__ . '/../views/admin/edit-user.php';
    }
    //  Supprimer un utilisateur (admin)
    public function deleteUser($id) {
        if($this->userModel->delete($id)) {
            $_SESSION['success'] = "Utilisateur supprimé avec succès";
        } else {
            $_SESSION['errors'] = ["Erreur lors de la suppression"];
        }
        header('Location: ' . BASE_URL . '/public/index.php?action=admin-users');
        exit();
    }
    //   Gestion des défis 
    public function challenges() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT c.*, u.username,
                  (SELECT COUNT(*) FROM submissions WHERE challenge_id = c.id) as submissions_count
                  FROM challenges c
                  JOIN users u ON c.user_id = u.id
                  ORDER BY c.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $challenges = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $countQuery = "SELECT COUNT(*) as total FROM challenges";
        $countStmt = $this->db->prepare($countQuery);
        $countStmt->execute();
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        $totalPages = ceil($total / $limit);

        require_once __DIR__ . '/../views/admin/challenges.php';
    }
    //   Gestion des solutions
    public function submissions() {
        // Vérifier si l'utilisateur est admin
        if(!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') != 'admin') {
            header('Location: ' . BASE_URL . '/public/index.php?action=home');
            exit();
        }

        // Pagination
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $query = "SELECT s.*, u.username, c.title as challenge_title, c.id as challenge_id,
                  (SELECT COUNT(*) FROM votes WHERE submission_id = s.id) as votes_count,
                  (SELECT COUNT(*) FROM comments WHERE submission_id = s.id) as comments_count
                  FROM submissions s
                  JOIN users u ON s.user_id = u.id
                  JOIN challenges c ON s.challenge_id = c.id
                  ORDER BY s.created_at DESC
                  LIMIT :limit OFFSET :offset";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $submissions = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $countQuery = "SELECT COUNT(*) as total FROM submissions";
        $countStmt = $this->db->prepare($countQuery);
        $countStmt->execute();
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        $totalPages = ceil($total / $limit);
        
        require_once __DIR__ . '/../views/admin/submissions.php';
    }

    //  Supprimer un défi (admin)
    public function deleteChallenge($id) {
        $challenge = $this->challengeModel->getById($id);
        
        if($challenge) {
            // Supprimer l'image associée
            if($challenge['image']) {
                $image_path = __DIR__ . '/../../public/uploads/' . $challenge['image'];
                if(file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            
            $this->challengeModel->delete($id, $challenge['user_id']);
            $_SESSION['success'] = "Défi supprimé avec succès";
        }
        
        header('Location: ' . BASE_URL . '/public/index.php?action=admin-challenges');
        exit();
    }

    //   Supprimer une solution (admin)
    public function deleteSubmission($id) {
        $submission = $this->submissionModel->getById($id);
        
        if($submission) {
            $this->submissionModel->delete($id, $submission['user_id']);
            $_SESSION['success'] = "Solution supprimée avec succès";
        }
        
        header('Location: ' . BASE_URL . '/public/index.php?action=admin-submissions');
        exit();
    }

    //   Statistiques des utilisateurs
    private function getUserStats() {
        $stats = [];
        
        $query = "SELECT COUNT(*) as total FROM users";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        $query = "SELECT COUNT(*) as total FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['new_this_week'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return $stats;
    }

    //   Statistiques des défis
    private function getChallengeStats() {
        $stats = [];
        
        $query = "SELECT COUNT(*) as total FROM challenges";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return $stats;
    }

    //   Statistiques des solutions
    private function getSubmissionStats() {
        $stats = [];
        
        $query = "SELECT COUNT(*) as total FROM submissions";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $stats['total'] = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        return $stats;
    }

    /**
     * Statistiques des commentaires
     */
    private function getCommentStats() {
        $query = "SELECT COUNT(*) as total FROM comments";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /**
     * Statistiques des votes
     */
    private function getVoteStats() {
        $query = "SELECT COUNT(*) as total FROM votes";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    /**
     * Activités récentes 
     */
    private function getRecentActivities($limit = 10) {
        $activities = [];
        
        // Nouveaux utilisateurs 
        $query = "SELECT 'user' as type, id, username as title, created_at 
                  FROM users 
                  ORDER BY created_at DESC 
                  LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
        
        // Nouveaux défis 
        $query = "SELECT 'challenge' as type, id, title, created_at 
                  FROM challenges 
                  ORDER BY created_at DESC 
                  LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
        
        // Nouvelles solutions 
        $query = "SELECT 'submission' as type, s.id, CONCAT(u.username, ' - ', c.title) as title, s.created_at 
                  FROM submissions s
                  JOIN users u ON s.user_id = u.id
                  JOIN challenges c ON s.challenge_id = c.id
                  ORDER BY s.created_at DESC 
                  LIMIT 5";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        $activities = array_merge($activities, $stmt->fetchAll(PDO::FETCH_ASSOC));
        
        // Trier par date
        usort($activities, function($a, $b) {
            return strtotime($b['created_at']) - strtotime($a['created_at']);
        });
        
        return array_slice($activities, 0, $limit);
    }
}
?>