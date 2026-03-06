<?php
require_once __DIR__ . '/../models/Submission.php';
require_once __DIR__ . '/../models/Comment.php';
require_once __DIR__ . '/../models/Vote.php';
require_once __DIR__ . '/../../config/database.php';

class SubmissionController {
    private $submissionModel;
    private $commentModel;
    private $voteModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->submissionModel = new Submission($this->db);
        $this->commentModel = new Comment($this->db);
        $this->voteModel = new Vote($this->db);
    }

    /**
     * Afficher le formulaire de création d'une solution
     */
    public function create($challengeId) {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['errors'] = ["Vous devez être connecté pour soumettre une solution"];
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Vérifier si l'utilisateur a déjà soumis une solution pour ce défi
        if($this->submissionModel->hasUserSubmitted($challengeId, $_SESSION['user_id'])) {
            $_SESSION['errors'] = ["Vous avez déjà soumis une solution pour ce défi"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenge&id=' . $challengeId);
            exit();
        }

        // Traitement du formulaire
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $code = trim($_POST['code'] ?? '');
            $language = $_POST['language'] ?? '';
            $explanation = trim($_POST['explanation'] ?? '');
            $github = trim($_POST['github'] ?? '');
            $demo = trim($_POST['demo'] ?? '');

            $errors = [];

            // Validation
            if(empty($code)) {
                $errors[] = "Le code est requis";
            }
            if(empty($language)) {
                $errors[] = "Le langage est requis";
            }
            if(empty($explanation)) {
                $errors[] = "L'explication est requise";
            }

            if(empty($errors)) {
                if($this->submissionModel->create($challengeId, $_SESSION['user_id'], $code, $language, $explanation, $github, $demo)) {
                    $_SESSION['success'] = "Solution soumise avec succès !";
                    header('Location: ' . BASE_URL . '/public/index.php?action=challenge&id=' . $challengeId);
                    exit();
                } else {
                    $errors[] = "Erreur lors de la soumission de la solution";
                }
            }

            if(!empty($errors)) {
                $_SESSION['errors'] = $errors;
            }
        }

        // Afficher le formulaire
        require_once __DIR__ . '/../views/submissions/create.php';
    }

    /**
     * Afficher les détails d'une solution avec ses commentaires
     */
    public function show($id) {
        // Récupérer la solution
        $submission = $this->submissionModel->getById($id);
        
        if(!$submission) {
            $_SESSION['errors'] = ["Solution non trouvée"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Récupérer les commentaires de cette solution
        $comments = $this->commentModel->getBySubmissionId($id);
        
        // Récupérer les votes
        $voteCount = $this->voteModel->count($id);
        $userVoted = isset($_SESSION['user_id']) ? 
            $this->voteModel->hasVoted($id, $_SESSION['user_id']) : false;

        require_once __DIR__ . '/../views/submissions/show.php';
    }

    /**
     * Modifier une solution
     */
    public function edit($id) {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Récupérer la solution
        $submission = $this->submissionModel->getById($id);

        if(!$submission) {
            $_SESSION['errors'] = ["Solution non trouvée"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Vérifier que l'utilisateur est le propriétaire
        if($submission['user_id'] != $_SESSION['user_id']) {
            $_SESSION['errors'] = ["Vous n'êtes pas autorisé à modifier cette solution"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenge&id=' . $submission['challenge_id']);
            exit();
        }

        // Traitement du formulaire
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $code = trim($_POST['code'] ?? '');
            $language = $_POST['language'] ?? '';
            $explanation = trim($_POST['explanation'] ?? '');
            $github = trim($_POST['github'] ?? '');
            $demo = trim($_POST['demo'] ?? '');

            $errors = [];

            if(empty($code)) $errors[] = "Le code est requis";
            if(empty($language)) $errors[] = "Le langage est requis";
            if(empty($explanation)) $errors[] = "L'explication est requise";

            if(empty($errors)) {
                if($this->submissionModel->update($id, $_SESSION['user_id'], $code, $language, $explanation, $github, $demo)) {
                    $_SESSION['success'] = "Solution modifiée avec succès !";
                    header('Location: ' . BASE_URL . '/public/index.php?action=submission&id=' . $id);
                    exit();
                } else {
                    $errors[] = "Erreur lors de la modification";
                }
            }

            if(!empty($errors)) {
                $_SESSION['errors'] = $errors;
            }
        }

        require_once __DIR__ . '/../views/submissions/edit.php';
    }

    /**
     * Supprimer une solution
     */
    public function delete($id) {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Récupérer la solution
        $submission = $this->submissionModel->getById($id);

        if(!$submission) {
            $_SESSION['errors'] = ["Solution non trouvée"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }
        
        // Vérifier que l'utilisateur est le propriétaire ou admin
        if($submission['user_id'] == $_SESSION['user_id'] || ($_SESSION['role'] ?? 'user') == 'admin') {
            if($this->submissionModel->delete($id, $_SESSION['user_id'])) {
                $_SESSION['success'] = "Solution supprimée avec succès";
            } else {
                $_SESSION['errors'] = ["Erreur lors de la suppression"];
            }
        } else {
            $_SESSION['errors'] = ["Vous n'êtes pas autorisé à supprimer cette solution"];
        }

        header('Location: ' . BASE_URL . '/public/index.php?action=challenge&id=' . $submission['challenge_id']);
        exit();
    }

    /**
     * Lister toutes les solutions d'un défi
     */
    public function index($challengeId) {
        $submissions = $this->submissionModel->getByChallengeId($challengeId);
        require_once __DIR__ . '/../views/submissions/index.php';
    }

    /**
     * Afficher les solutions soumises par l'utilisateur connecté
     */
    public function mySubmissions() {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['errors'] = ["Vous devez être connecté pour voir vos solutions"];
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Récupérer les solutions de l'utilisateur
        $submissions = $this->submissionModel->getByUserId($_SESSION['user_id']);
        
        require_once __DIR__ . '/../views/submissions/my-submissions.php';
    }

    /**
     * Afficher le classement des solutions les mieux notées - CORRIGÉ avec bindValue
     */
    public function ranking() {
        // Pagination
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        // Forcer les valeurs en integers
        $limit = (int)$limit;
        $offset = (int)$offset;
        
        // Filtres
        $category = $_GET['category'] ?? '';
        $language = $_GET['language'] ?? '';
        $period = $_GET['period'] ?? 'all';
        
        // Construire la requête avec des paramètres nommés
        $sql = "SELECT s.*, u.username, u.avatar, c.title as challenge_title, c.id as challenge_id,
                COUNT(v.id) as votes_count,
                (SELECT COUNT(*) FROM comments WHERE submission_id = s.id) as comments_count
                FROM submissions s
                JOIN users u ON s.user_id = u.id
                JOIN challenges c ON s.challenge_id = c.id
                LEFT JOIN votes v ON s.id = v.submission_id
                WHERE 1=1";
        
        // Filtre par catégorie
        if(!empty($category)) {
            $sql .= " AND c.category = :category";
        }
        
        // Filtre par langage
        if(!empty($language)) {
            $sql .= " AND s.language = :language";
        }
        
        // Filtre par période
        if($period == 'week') {
            $sql .= " AND s.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        } elseif($period == 'month') {
            $sql .= " AND s.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        } elseif($period == 'year') {
            $sql .= " AND s.created_at >= DATE_SUB(NOW(), INTERVAL 365 DAY)";
        }
        
        $sql .= " GROUP BY s.id ORDER BY votes_count DESC, s.created_at DESC LIMIT :limit OFFSET :offset";
        
        // Compter le total pour la pagination
        $countSql = "SELECT COUNT(DISTINCT s.id) as total FROM submissions s
                     JOIN challenges c ON s.challenge_id = c.id
                     LEFT JOIN votes v ON s.id = v.submission_id
                     WHERE 1=1";
        
        if(!empty($category)) {
            $countSql .= " AND c.category = :category";
        }
        
        if(!empty($language)) {
            $countSql .= " AND s.language = :language";
        }
        
        if($period == 'week') {
            $countSql .= " AND s.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
        } elseif($period == 'month') {
            $countSql .= " AND s.created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)";
        } elseif($period == 'year') {
            $countSql .= " AND s.created_at >= DATE_SUB(NOW(), INTERVAL 365 DAY)";
        }
        
        // Exécuter la requête de comptage
        $countStmt = $this->db->prepare($countSql);
        
        if(!empty($category)) {
            $countStmt->bindValue(':category', $category, PDO::PARAM_STR);
        }
        if(!empty($language)) {
            $countStmt->bindValue(':language', $language, PDO::PARAM_STR);
        }
        
        $countStmt->execute();
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        $totalPages = ceil($total / $limit);
        
        // Exécuter la requête principale
        $stmt = $this->db->prepare($sql);
        
        if(!empty($category)) {
            $stmt->bindValue(':category', $category, PDO::PARAM_STR);
        }
        if(!empty($language)) {
            $stmt->bindValue(':language', $language, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        
        $stmt->execute();
        $rankings = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Passer les variables à la vue
        $page = $page;
        $totalPages = $totalPages;
        $category = $category;
        $language = $language;
        $period = $period;
        
        require_once __DIR__ . '/../views/ranking.php';
    }

    /**
     * Récupérer toutes les solutions pour l'admin
     */
    public function getAll() {
        // Vérifier si l'utilisateur est admin
        if(!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 'user') != 'admin') {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;
        
        $limit = (int)$limit;
        $offset = (int)$offset;
        
        $query = "SELECT s.*, u.username, c.title as challenge_title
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

    /**
     * Ajouter un commentaire 
     */
    public function addComment() {
        $commentController = new CommentController();
        $commentController->add();
    }
}
?>