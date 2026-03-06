<?php
require_once __DIR__ . '/../models/Challenge.php';
require_once __DIR__ . '/../models/Submission.php';
require_once __DIR__ . '/../../config/database.php';

class ChallengeController {
    private $challengeModel;
    private $submissionModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->challengeModel = new Challenge();
        $this->submissionModel = new Submission($this->db);
    }

    /**
     * Affiche la liste de tous les défis
     */
    public function index() {
        $challenges = $this->challengeModel->getAll();
        require_once __DIR__ . '/../views/challenges/index.php';
    }

    /**
     * Affiche les détails d'un défi spécifique avec ses solutions
     * @param int $id L'ID du défi
     */
    public function show($id) {
        // Récupérer les informations du défi
        $challenge = $this->challengeModel->getById($id);
        
        // Vérifier si le défi existe
        if(!$challenge) {
            $_SESSION['errors'] = ["Défi non trouvé"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Récupérer toutes les solutions pour ce défi
        $submissions = $this->submissionModel->getByChallengeId($id);
        
        // Vérifier si l'utilisateur connecté a déjà soumis une solution
        $userSubmitted = false;
        if(isset($_SESSION['user_id'])) {
            $userSubmitted = $this->submissionModel->hasUserSubmitted($id, $_SESSION['user_id']);
        }

        // Passer les variables à la vue
        require_once __DIR__ . '/../views/challenges/show.php';
    }

    /**
     * Affiche le formulaire de création et traite la soumission
     */
    public function create() {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['errors'] = ["Vous devez être connecté pour créer un défi"];
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Traitement du formulaire si méthode POST
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Récupération et validation des données
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $problem_statement = trim($_POST['problem_statement'] ?? '');
            $examples = trim($_POST['examples'] ?? '');
            $constraints = trim($_POST['constraints'] ?? '');
            $category = $_POST['category'] ?? '';
            $difficulty = $_POST['difficulty'] ?? '';
            $points = (int)($_POST['points'] ?? 100);
            $deadline = $_POST['deadline'] ?? null;
            
            // Validation des champs requis
            $errors = [];
            if(empty($title)) $errors[] = "Le titre est requis";
            if(empty($description)) $errors[] = "La description est requise";
            if(empty($problem_statement)) $errors[] = "L'énoncé du problème est requis";
            if(empty($category)) $errors[] = "La catégorie est requise";
            if(empty($difficulty)) $errors[] = "La difficulté est requise";
            
            if(empty($errors)) {
                // Gestion de l'image uploadée
                $image = null;
                if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $filename = $_FILES['image']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    
                    if(in_array($ext, $allowed)) {
                        $image = uniqid() . '_' . $filename;
                        $upload_path = __DIR__ . '/../../public/uploads/' . $image;
                        move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
                    } else {
                        $errors[] = "Format d'image non autorisé (jpg, jpeg, png, gif uniquement)";
                    }
                }
                
                if(empty($errors)) {
                    // Création du défi
                    if($this->challengeModel->create(
                        $_SESSION['user_id'], 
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
                    )) {
                        $_SESSION['success'] = "Défi créé avec succès !";
                        header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
                        exit();
                    } else {
                        $errors[] = "Erreur lors de la création du défi";
                    }
                }
            }
            
            // Si erreurs, les stocker en session
            if(!empty($errors)) {
                $_SESSION['errors'] = $errors;
            }
        }
        
        // Afficher le formulaire de création
        require_once __DIR__ . '/../views/challenges/create.php';
    }

    /**
     * Affiche le formulaire d'édition d'un défi
     * @param int $id L'ID du défi à modifier
     */
    public function edit($id) {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        $challenge = $this->challengeModel->getById($id);
        
        // Vérifier si le défi existe
        if(!$challenge) {
            $_SESSION['errors'] = ["Défi non trouvé"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }
        
        // Vérifier si l'utilisateur est le propriétaire
        if($challenge['user_id'] != $_SESSION['user_id']) {
            $_SESSION['errors'] = ["Vous n'êtes pas autorisé à modifier ce défi"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Traitement du formulaire si méthode POST
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = trim($_POST['title'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $problem_statement = trim($_POST['problem_statement'] ?? '');
            $examples = trim($_POST['examples'] ?? '');
            $constraints = trim($_POST['constraints'] ?? '');
            $category = $_POST['category'] ?? '';
            $difficulty = $_POST['difficulty'] ?? '';
            $points = (int)($_POST['points'] ?? 100);
            $deadline = $_POST['deadline'] ?? null;
            
            $errors = [];
            if(empty($title)) $errors[] = "Le titre est requis";
            if(empty($description)) $errors[] = "La description est requise";
            if(empty($problem_statement)) $errors[] = "L'énoncé du problème est requis";
            
            if(empty($errors)) {
                // Gestion de la nouvelle image
                $image = $challenge['image']; // Garder l'ancienne image par défaut
                
                if(isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $filename = $_FILES['image']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    
                    if(in_array($ext, $allowed)) {
                        // Supprimer l'ancienne image si elle existe
                        if($challenge['image']) {
                            $old_image_path = __DIR__ . '/../../public/uploads/' . $challenge['image'];
                            if(file_exists($old_image_path)) {
                                unlink($old_image_path);
                            }
                        }
                        
                        $image = uniqid() . '_' . $filename;
                        $upload_path = __DIR__ . '/../../public/uploads/' . $image;
                        move_uploaded_file($_FILES['image']['tmp_name'], $upload_path);
                    }
                }
                
                if($this->challengeModel->update(
                    $id,
                    $_SESSION['user_id'],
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
                )) {
                    $_SESSION['success'] = "Défi modifié avec succès !";
                    header('Location: ' . BASE_URL . '/public/index.php?action=challenge&id=' . $id);
                    exit();
                }
            }
            
            if(!empty($errors)) {
                $_SESSION['errors'] = $errors;
            }
        }
        
        require_once __DIR__ . '/../views/challenges/edit.php';
    }

    /**
     * Supprime un défi
     * @param int $id L'ID du défi à supprimer
     */
    public function delete($id) {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        $challenge = $this->challengeModel->getById($id);
        
        // Vérifier si le défi existe
        if(!$challenge) {
            $_SESSION['errors'] = ["Défi non trouvé"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }
        
        // Vérifier si l'utilisateur est le propriétaire
        if($challenge['user_id'] != $_SESSION['user_id']) {
            $_SESSION['errors'] = ["Vous n'êtes pas autorisé à supprimer ce défi"];
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
            exit();
        }

        // Supprimer l'image associée
        if($challenge['image']) {
            $image_path = __DIR__ . '/../../public/uploads/' . $challenge['image'];
            if(file_exists($image_path)) {
                unlink($image_path);
            }
        }

        if($this->challengeModel->delete($id, $_SESSION['user_id'])) {
            $_SESSION['success'] = "Défi supprimé avec succès";
        } else {
            $_SESSION['errors'] = ["Erreur lors de la suppression du défi"];
        }

        header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        exit();
    }

    /**
     * Recherche des défis
     */
    public function search() {
        $keyword = $_GET['q'] ?? '';
        $category = $_GET['category'] ?? '';
        $difficulty = $_GET['difficulty'] ?? '';
        $sort = $_GET['sort'] ?? 'recent';
        
        $challenges = $this->challengeModel->search($keyword, $category, $difficulty, $sort);
        
        require_once __DIR__ . '/../views/challenges/search.php';
    }

    /**
     *  Afficher les défis créés par l'utilisateur connecté
     */
    public function myChallenges() {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['errors'] = ["Vous devez être connecté pour voir vos défis"];
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Récupérer les défis de l'utilisateur
        $challenges = $this->challengeModel->getByUserId($_SESSION['user_id']);
        
        require_once __DIR__ . '/../views/challenges/my-challenges.php';
    }

    /**
     * Récupérer les défis populaires pour le classement
     */
    public function ranking() {
        $challenges = $this->challengeModel->getRanking();
        require_once __DIR__ . '/../views/challenges/ranking.php';
    }
}
?>