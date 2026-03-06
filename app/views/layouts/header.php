<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ChallengeHub - Défis de programmation</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo BASE_URL; ?>/public/css/style.css">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <!-- Logo / Brand -->
            <a class="navbar-brand" href="<?php echo BASE_URL; ?>/public/index.php">
                <i class="fas fa-code"></i> ChallengeHub
            </a>
            
            <!-- Toggle button for mobile -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/public/index.php?action=challenges">
                            <i class="fas fa-tasks"></i> Défis
                        </a>
                    </li>
                    
                  
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/public/index.php?action=ranking">
                            <i class="fas fa-trophy" style="color: #a371f7;"></i> Classement
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/public/index.php?action=search">
                            <i class="fas fa-search"></i> Rechercher
                        </a>
                    </li>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/public/index.php?action=create-challenge">
                                <i class="fas fa-plus-circle"></i> Créer un défi
                            </a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Lien ADMIN (visible seulement pour les admins) -->
                    <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="<?php echo BASE_URL; ?>/public/index.php?action=admin">
                                <i class="fas fa-crown"></i> Admin
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <!-- User menu -->
                <ul class="navbar-nav">
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <!-- Utilisateur connecté -->
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <!-- Lien Profil -->
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>/public/index.php?action=profile">
                                        <i class="fas fa-id-card"></i> Mon Profil
                                    </a>
                                </li>
                                
                                <!-- Lien Mes défis -->
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>/public/index.php?action=my-challenges">
                                        <i class="fas fa-trophy"></i> Mes défis
                                    </a>
                                </li>
                                
                                <!-- Lien Mes solutions -->
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>/public/index.php?action=my-submissions">
                                        <i class="fas fa-code"></i> Mes solutions
                                    </a>
                                </li>
                                
                                <!-- Lien Admin dans dropdown (optionnel) -->
                                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item text-warning" href="<?php echo BASE_URL; ?>/public/index.php?action=admin">
                                            <i class="fas fa-crown"></i> Administration
                                        </a>
                                    </li>
                                <?php endif; ?>
                                
                                <li><hr class="dropdown-divider"></li>
                                
                                <!-- Lien Déconnexion -->
                                <li>
                                    <a class="dropdown-item" href="<?php echo BASE_URL; ?>/public/index.php?action=logout">
                                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                                    </a>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <!-- Visiteur (non connecté) -->
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/public/index.php?action=login">
                                <i class="fas fa-sign-in-alt"></i> Connexion
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/public/index.php?action=register">
                                <i class="fas fa-user-plus"></i> Inscription
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main content container -->
    <main class="container my-4">
        <!-- Messages de succès -->
        <?php if(isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle"></i>
                <?php 
                    echo htmlspecialchars($_SESSION['success']);
                    unset($_SESSION['success']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Messages d'erreur -->
        <?php if(isset($_SESSION['errors']) && !empty($_SESSION['errors'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                <ul class="mb-0">
                    <?php 
                        foreach($_SESSION['errors'] as $error) {
                            echo "<li>" . htmlspecialchars($error) . "</li>";
                        }
                        unset($_SESSION['errors']);
                    ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>