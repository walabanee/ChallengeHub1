<?php
require_once __DIR__ . '/../models/Vote.php';
require_once __DIR__ . '/../../config/database.php';

class VoteController {
    private $voteModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->voteModel = new Vote($this->db);
    }

    /**
     * Gérer les votes (AJAX)
     */
    public function vote() {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'error' => 'Non authentifié']);
            exit();
        }

        // Vérifier que c'est une requête POST
        if($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'Méthode non autorisée']);
            exit();
        }

        // Récupérer les données
        $submissionId = isset($_POST['submission_id']) ? (int)$_POST['submission_id'] : 0;
        $action = isset($_POST['action']) ? $_POST['action'] : '';

        if($submissionId <= 0 || !in_array($action, ['add', 'remove'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Données invalides']);
            exit();
        }

        // Exécuter l'action
        $success = false;
        if($action == 'add') {
            $success = $this->voteModel->add($submissionId, $_SESSION['user_id']);
        } else if($action == 'remove') {
            $success = $this->voteModel->remove($submissionId, $_SESSION['user_id']);
        }

        if($success) {
            $count = $this->voteModel->count($submissionId);
            echo json_encode(['success' => true, 'count' => $count]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Action impossible']);
        }
        exit();
    }
}
?>