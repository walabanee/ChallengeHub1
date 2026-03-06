<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

define('ROOT_PATH', dirname(__DIR__));
define('BASE_URL', '/ChallengeHub');

// Autoloader pour charger automatiquement les classes
spl_autoload_register(function ($class) {
    $paths = [
        ROOT_PATH . '/app/controllers/' . $class . '.php',
        ROOT_PATH . '/app/models/' . $class . '.php'
    ];
    
    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

// Récupérer l'action depuis l'URL
$action = isset($_GET['action']) ? $_GET['action'] : 'home';

// Routage des actions
switch($action) {
    case 'register':
        $controller = new AuthController();
        $controller->register();
        break;
        
    case 'login':
        $controller = new AuthController();
        $controller->login();
        break;
        
    case 'logout':
        $controller = new AuthController();
        $controller->logout();
        break;
        
    case 'profile':
        $controller = new AuthController();
        $controller->profile();
        break;
    
    case 'challenges':
        $controller = new ChallengeController();
        $controller->index();
        break;
        
    case 'challenge':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new ChallengeController();
            $controller->show($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
        
    case 'create-challenge':
        $controller = new ChallengeController();
        $controller->create();
        break;
        
    case 'edit-challenge':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new ChallengeController();
            $controller->edit($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
        
    case 'delete-challenge':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new ChallengeController();
            $controller->delete($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
        
    case 'search':
        $controller = new ChallengeController();
        $controller->search();
        break;
        
    case 'my-challenges':
        $controller = new ChallengeController();
        $controller->myChallenges();
        break;
    
    case 'submissions':
        if(isset($_GET['challenge_id'])) {
            $controller = new SubmissionController();
            $controller->index($_GET['challenge_id']);
        }
        break;
        
    case 'submission':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new SubmissionController();
            $controller->show($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
        
    case 'create-submission':
        if(isset($_GET['challenge_id']) && is_numeric($_GET['challenge_id'])) {
            $controller = new SubmissionController();
            $controller->create($_GET['challenge_id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
        
    case 'edit-submission':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new SubmissionController();
            $controller->edit($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
        
    case 'delete-submission':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new SubmissionController();
            $controller->delete($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
        
    case 'my-submissions':
        $controller = new SubmissionController();
        $controller->mySubmissions();
        break;
    
    case 'ranking':
        $controller = new SubmissionController();
        $controller->ranking();
        break;
    
    case 'add-comment':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller = new CommentController();
            $controller->add();
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
    
    case 'delete-comment':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new CommentController();
            $controller->delete($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
    
    case 'vote':
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $controller = new VoteController();
            $controller->vote();
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
        }
        break;
    
   
    case 'admin':
        $controller = new AdminController();
        $controller->dashboard();
        break;
    
    case 'admin-users':
        $controller = new AdminController();
        $controller->users();
        break;
    
    case 'admin-edit-user':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new AdminController();
            $controller->editUser($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=admin-users');
        }
        break;
    
    case 'admin-delete-user':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new AdminController();
            $controller->deleteUser($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=admin-users');
        }
        break;
    
    case 'admin-challenges':
        $controller = new AdminController();
        $controller->challenges();
        break;
    
    case 'admin-delete-challenge':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new AdminController();
            $controller->deleteChallenge($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=admin-challenges');
        }
        break;
    
    case 'admin-submissions':
        $controller = new AdminController();
        $controller->submissions();
        break;
    
    case 'admin-delete-submission':
        if(isset($_GET['id']) && is_numeric($_GET['id'])) {
            $controller = new AdminController();
            $controller->deleteSubmission($_GET['id']);
        } else {
            header('Location: ' . BASE_URL . '/public/index.php?action=admin-submissions');
        }
        break;
    
    case 'admin-stats':
        $controller = new AdminController();
        $controller->statistics();
        break;
    
    case 'home':
    default:
        require_once ROOT_PATH . '/app/views/home.php';
        break;
}
?>