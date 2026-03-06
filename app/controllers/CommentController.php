<?php
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../../config/database.php';

class CommentController {
    private $commentModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->commentModel = new Comment($this->db);
    }

    /**
     * Ajouter un commentaire
     */
    public function add() {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['errors'] = ["Vous devez être connecté pour commenter"];
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Vérifier que c'est une requête POST
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Récupérer les données du formulaire
        $submissionId = isset($_POST['submission_id']) ? (int)$_POST['submission_id'] : 0;
        $content = isset($_POST['content']) ? trim($_POST['content']) : '';

        // Validation
        if(empty($content)) {
            $_SESSION['errors'] = ["Le commentaire ne peut pas être vide"];
            header('Location: ' . BASE_URL . '/public/index.php?action=submission&id=' . $submissionId);
            exit();
        }

        if($submissionId <= 0) {
            $_SESSION['errors'] = ["ID de soumission invalide"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Ajouter le commentaire
        try {
            if($this->commentModel->create($submissionId, $_SESSION['user_id'], $content)) {
                $_SESSION['success'] = "Commentaire ajouté avec succès";
            } else {
                $_SESSION['errors'] = ["Erreur lors de l'ajout du commentaire"];
            }
        } catch (Exception $e) {
            $_SESSION['errors'] = ["Erreur: " . $e->getMessage()];
        }

        // Redirection - PAS DE ECHO OU VAR_DUMP AVANT CETTE LIGNE
        header('Location: ' . BASE_URL . '/public/index.php?action=submission&id=' . $submissionId);
        exit();
    }

    /**
     * Supprimer un commentaire
     */
    public function delete($id) {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['errors'] = ["Vous devez être connecté"];
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Valider l'ID
        $id = (int)$id;
        if($id <= 0) {
            $_SESSION['errors'] = ["ID de commentaire invalide"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Récupérer le commentaire pour vérifier le propriétaire
        $comment = $this->commentModel->getById($id);
        
        if(!$comment) {
            $_SESSION['errors'] = ["Commentaire non trouvé"];
            header('Location: ' . $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Vérifier si l'utilisateur est le propriétaire ou admin
        if($comment['user_id'] == $_SESSION['user_id'] || (isset($_SESSION['role']) && $_SESSION['role'] == 'admin')) {
            if($this->commentModel->delete($id, $_SESSION['user_id'])) {
                $_SESSION['success'] = "Commentaire supprimé avec succès";
            } else {
                $_SESSION['errors'] = ["Erreur lors de la suppression du commentaire"];
            }
        } else {
            $_SESSION['errors'] = ["Vous n'êtes pas autorisé à supprimer ce commentaire"];
        }

        // Redirection
        header('Location: ' . $_SERVER['HTTP_REFERER'] ?? BASE_URL . '/public/index.php?action=challenges');
        exit();
    }

    /**
     * Récupérer les commentaires d'une soumission 
     */
    public function getBySubmission($submissionId) {
        // Cette méthode peut être appelée via AJAX
        $submissionId = (int)$submissionId;
        
        if($submissionId <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'ID invalide']);
            exit();
        }

        $comments = $this->commentModel->getBySubmissionId($submissionId);
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'comments' => $comments]);
        exit();
    }
}
?>