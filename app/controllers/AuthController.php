<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../../config/database.php';

class AuthController {
    private $userModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->userModel = new User($this->db);
    }

    /**
     * Inscription d'un nouvel utilisateur
     */
    public function register() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = trim($_POST['username'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            $errors = [];

            // Validation
            if(empty($username)) $errors[] = "Le nom d'utilisateur est requis";
            if(empty($email)) $errors[] = "L'email est requis";
            if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";
            if(empty($password)) $errors[] = "Le mot de passe est requis";
            if(strlen($password) < 6) $errors[] = "Le mot de passe doit contenir au moins 6 caractères";
            if($password !== $confirm_password) $errors[] = "Les mots de passe ne correspondent pas";

            if(empty($errors)) {
                if($this->userModel->register($username, $email, $password)) {
                    $_SESSION['success'] = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                    header('Location: ' . BASE_URL . '/public/index.php?action=login');
                    exit();
                } else {
                    $errors[] = "Cet email est déjà utilisé";
                }
            }

            if(!empty($errors)) {
                $_SESSION['errors'] = $errors;
                header('Location: ' . BASE_URL . '/public/index.php?action=register');
                exit();
            }
        }

        require_once __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Connexion utilisateur
     */
    public function login() {
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->login($email, $password);

            if($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'] ?? 'user';
                $_SESSION['success'] = "Bienvenue " . $user['username'] . " !";
                header('Location: ' . BASE_URL . '/public/index.php?action=challenges');
                exit();
            } else {
                $_SESSION['errors'] = ["Email ou mot de passe incorrect"];
                header('Location: ' . BASE_URL . '/public/index.php?action=login');
                exit();
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Déconnexion utilisateur
     */
    public function logout() {
        session_destroy();
        header('Location: ' . BASE_URL . '/public/index.php');
        exit();
    }

    /**
     * Afficher et modifier le profil utilisateur
     */
    public function profile() {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            $_SESSION['errors'] = ["Vous devez être connecté pour accéder à votre profil"];
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Récupérer les informations de l'utilisateur
        $user = $this->userModel->getById($_SESSION['user_id']);

        if(!$user) {
            $_SESSION['errors'] = ["Utilisateur non trouvé"];
            header('Location: ' . BASE_URL . '/public/index.php?action=logout');
            exit();
        }

        // Traitement du formulaire
        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Modification du profil
            if(isset($_POST['update_profile'])) {
                $username = trim($_POST['username'] ?? '');
                $email = trim($_POST['email'] ?? '');
                $bio = trim($_POST['bio'] ?? '');
                $github = trim($_POST['github'] ?? '');
                $skills = trim($_POST['skills'] ?? '');

                $errors = [];

                // Validation
                if(empty($username)) $errors[] = "Le nom d'utilisateur est requis";
                if(empty($email)) $errors[] = "L'email est requis";
                if(!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Email invalide";

                // Gestion de l'avatar
                $avatar = $user['avatar'];
                if(isset($_FILES['avatar']) && $_FILES['avatar']['error'] == 0) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
                    $filename = $_FILES['avatar']['name'];
                    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
                    
                    if(in_array($ext, $allowed)) {
                        // Supprimer l'ancien avatar si existe
                        if($avatar && file_exists(__DIR__ . '/../../public/uploads/' . $avatar)) {
                            unlink(__DIR__ . '/../../public/uploads/' . $avatar);
                        }
                        
                        $avatar = uniqid() . '_avatar.' . $ext;
                        $upload_path = __DIR__ . '/../../public/uploads/' . $avatar;
                        
                        if(move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
                            // Succès
                        } else {
                            $errors[] = "Erreur lors du téléchargement de l'image";
                            $avatar = $user['avatar'];
                        }
                    } else {
                        $errors[] = "Format d'image non autorisé (jpg, jpeg, png, gif uniquement)";
                        $avatar = $user['avatar'];
                    }
                }

                if(empty($errors)) {
                    if($this->userModel->update($_SESSION['user_id'], $username, $email, $bio, $github, $skills, $avatar)) {
                        $_SESSION['username'] = $username;
                        $_SESSION['success'] = "Profil mis à jour avec succès";
                    } else {
                        $errors[] = "Erreur lors de la mise à jour du profil";
                    }
                }

                if(!empty($errors)) {
                    $_SESSION['errors'] = $errors;
                }
                
                header('Location: ' . BASE_URL . '/public/index.php?action=profile');
                exit();
            }
            
            // Suppression de compte
            if(isset($_POST['delete_account'])) {
                $this->deleteAccount();
            }
        }

        require_once __DIR__ . '/../views/auth/profile.php';
    }

    /**
     * Supprimer le compte utilisateur
     */
    public function deleteAccount() {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        // Vérifier le mot de passe pour confirmation
        $password = $_POST['password'] ?? '';
        $user = $this->userModel->getById($_SESSION['user_id']);
        
        if(!$user) {
            $_SESSION['errors'] = ["Utilisateur non trouvé"];
            header('Location: ' . BASE_URL . '/public/index.php?action=profile');
            exit();
        }

        if(!password_verify($password, $user['password'])) {
            $_SESSION['errors'] = ["Mot de passe incorrect. La suppression a été annulée."];
            header('Location: ' . BASE_URL . '/public/index.php?action=profile');
            exit();
        }

        // Supprimer l'avatar si existe
        if(!empty($user['avatar']) && file_exists(__DIR__ . '/../../public/uploads/' . $user['avatar'])) {
            unlink(__DIR__ . '/../../public/uploads/' . $user['avatar']);
        }

        // Supprimer le compte
        if($this->userModel->delete($_SESSION['user_id'])) {
            session_destroy();
            $_SESSION['success'] = "Votre compte a été supprimé avec succès. Nous espérons vous revoir bientôt !";
            header('Location: ' . BASE_URL . '/public/index.php');
            exit();
        } else {
            $_SESSION['errors'] = ["Erreur lors de la suppression du compte"];
            header('Location: ' . BASE_URL . '/public/index.php?action=profile');
            exit();
        }
    }

    /**
     * Changer le mot de passe 
     */
    public function changePassword() {
        // Vérifier si l'utilisateur est connecté
        if(!isset($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/public/index.php?action=login');
            exit();
        }

        if($_SERVER['REQUEST_METHOD'] == 'POST') {
            $current_password = $_POST['current_password'] ?? '';
            $new_password = $_POST['new_password'] ?? '';
            $confirm_password = $_POST['confirm_password'] ?? '';

            $errors = [];

            // Récupérer l'utilisateur pour vérifier le mot de passe actuel
            $user = $this->userModel->getById($_SESSION['user_id']);
            
            if(!password_verify($current_password, $user['password'])) {
                $errors[] = "Mot de passe actuel incorrect";
            }

            if(strlen($new_password) < 6) {
                $errors[] = "Le nouveau mot de passe doit contenir au moins 6 caractères";
            }

            if($new_password !== $confirm_password) {
                $errors[] = "Les nouveaux mots de passe ne correspondent pas";
            }

            if(empty($errors)) {
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                if($this->userModel->updatePassword($_SESSION['user_id'], $hashed_password)) {
                    $_SESSION['success'] = "Mot de passe modifié avec succès";
                } else {
                    $errors[] = "Erreur lors de la modification du mot de passe";
                }
            }

            if(!empty($errors)) {
                $_SESSION['errors'] = $errors;
            }
            
            header('Location: ' . BASE_URL . '/public/index.php?action=profile');
            exit();
        }
    }
}
?>