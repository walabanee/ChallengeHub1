<?php 

$userSubmitted = isset($userSubmitted) ? $userSubmitted : false;
$submissions = isset($submissions) ? $submissions : [];
require_once __DIR__ . '/../layouts/header.php'; 
?>

<div class="row">
    <div class="col-md-8">
        <!-- Détails du défi -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><?php echo htmlspecialchars($challenge['title'] ?? 'Défi'); ?></h4>
            </div>
            <div class="card-body">
                <?php if(!empty($challenge['image'])): ?>
                    <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $challenge['image']; ?>" 
                         class="img-fluid rounded mb-3" alt="<?php echo htmlspecialchars($challenge['title']); ?>">
                <?php endif; ?>
                
                <h5>Description</h5>
                <p><?php echo nl2br(htmlspecialchars($challenge['description'] ?? '')); ?></p>
                
                <!-- Section Énoncé du problème -->
                <div class="mt-4">
                    <h5><i class="fas fa-question-circle"></i> Énoncé du problème</h5>
                    <?php if(!empty($challenge['problem_statement'])): ?>
                        <div class="bg-light p-4 rounded border">
                            <?php echo nl2br(htmlspecialchars($challenge['problem_statement'])); ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i> 
                            Aucun énoncé n'a été fourni pour ce défi.
                        </div>
                    <?php endif; ?>
                </div>
                
                <?php if(!empty($challenge['examples'])): ?>
                    <div class="mt-4">
                        <h5>Exemples</h5>
                        <pre class="bg-dark text-light p-3 rounded"><?php echo htmlspecialchars($challenge['examples']); ?></pre>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($challenge['constraints'])): ?>
                    <div class="mt-4">
                        <h5>Contraintes</h5>
                        <pre class="bg-dark text-light p-3 rounded"><?php echo htmlspecialchars($challenge['constraints']); ?></pre>
                    </div>
                <?php endif; ?>
                
                <div class="text-muted mt-3">
                    <small>Créé le <?php echo date('d/m/Y', strtotime($challenge['created_at'] ?? 'now')); ?></small>
                </div>
            </div>
        </div>
        
        <!-- Section des solutions -->
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-code"></i> Solutions proposées (<?php echo count($submissions); ?>)</h5>
                <?php if(isset($_SESSION['user_id']) && !$userSubmitted): ?>
                    <a href="<?php echo BASE_URL; ?>/public/index.php?action=create-submission&challenge_id=<?php echo $challenge['id']; ?>" 
                       class="btn btn-light btn-sm">
                        <i class="fas fa-plus"></i> Proposer une solution
                    </a>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <?php if(empty($submissions)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-code fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucune solution proposée pour le moment.</p>
                        <?php if(isset($_SESSION['user_id']) && !$userSubmitted): ?>
                            <a href="<?php echo BASE_URL; ?>/public/index.php?action=create-submission&challenge_id=<?php echo $challenge['id']; ?>" 
                               class="btn btn-primary">
                                <i class="fas fa-plus-circle"></i> Soyez le premier à proposer une solution !
                            </a>
                        <?php elseif(!isset($_SESSION['user_id'])): ?>
                            <a href="<?php echo BASE_URL; ?>/public/index.php?action=login" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Connectez-vous pour proposer une solution
                            </a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach($submissions as $submission): ?>
                            <div class="col-md-12 mb-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="d-flex">
                                                
                                                <?php 
                                                $submissionAvatar = !empty($submission['avatar']) ? $submission['avatar'] : 'default-avatar.png';
                                                ?>
                                                <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $submissionAvatar; ?>" 
                                                     class="rounded-circle me-3" width="50" height="50" 
                                                     onerror="this.src='<?php echo BASE_URL; ?>/public/uploads/default-avatar.png'"
                                                     alt="Avatar de <?php echo htmlspecialchars($submission['username'] ?? ''); ?>"
                                                     style="object-fit: cover;">
                                                <div>
                                                    <h6 class="mb-1">
                                                        <strong><?php echo htmlspecialchars($submission['username'] ?? 'Anonyme'); ?></strong>
                                                        <span class="badge bg-info ms-2"><?php echo htmlspecialchars($submission['language'] ?? ''); ?></span>
                                                    </h6>
                                                    <p class="mb-2"><?php echo substr(htmlspecialchars($submission['explanation'] ?? ''), 0, 200); ?>...</p>
                                                    <div class="d-flex gap-3">
                                                        <small class="text-muted">
                                                            <i class="fas fa-heart text-danger"></i> <?php echo $submission['votes_count'] ?? 0; ?> votes
                                                        </small>
                                                        <small class="text-muted">
                                                            <i class="fas fa-comment"></i> <?php echo $submission['comments_count'] ?? 0; ?> commentaires
                                                        </small>
                                                        <small class="text-muted">
                                                            <i class="far fa-clock"></i> <?php echo date('d/m/Y', strtotime($submission['created_at'] ?? 'now')); ?>
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href="<?php echo BASE_URL; ?>/public/index.php?action=submission&id=<?php echo $submission['id']; ?>" 
                                               class="btn btn-outline-primary btn-sm">
                                                Voir la solution
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    

    <div class="col-md-4">
        <!-- Carte d'informations -->
        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informations</h5>
            </div>
            <div class="card-body">
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong><i class="fas fa-user"></i> Créé par:</strong><br>
                        <div class="d-flex align-items-center mt-1">
                           
                            <?php 
                            $creatorAvatar = !empty($challenge['avatar']) ? $challenge['avatar'] : 'default-avatar.png';
                            ?>
                            <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $creatorAvatar; ?>" 
                                 class="rounded-circle me-2" width="30" height="30" 
                                 onerror="this.src='<?php echo BASE_URL; ?>/public/uploads/default-avatar.png'"
                                 alt="Avatar de <?php echo htmlspecialchars($challenge['username'] ?? ''); ?>"
                                 style="object-fit: cover;">
                            <?php echo htmlspecialchars($challenge['username'] ?? 'Inconnu'); ?>
                        </div>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-tag"></i> Catégorie:</strong><br>
                        <span class="badge bg-primary mt-1"><?php echo $challenge['category'] ?? 'Non catégorisé'; ?></span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-chart-bar"></i> Difficulté:</strong><br>
                        <?php 
                        $difficulty = $challenge['difficulty'] ?? 'moyen';
                        $badgeColor = $difficulty == 'facile' ? 'success' : ($difficulty == 'moyen' ? 'warning' : 'danger');
                        ?>
                        <span class="badge bg-<?php echo $badgeColor; ?> mt-1">
                            <?php echo ucfirst($difficulty); ?>
                        </span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-star"></i> Points:</strong><br>
                        <span class="badge bg-info mt-1"><?php echo $challenge['points'] ?? 0; ?> pts</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-calendar"></i> Date limite:</strong><br>
                        <span class="mt-1 d-block">
                            <?php 
                            if(!empty($challenge['deadline']) && $challenge['deadline'] != '0000-00-00') {
                                echo date('d/m/Y', strtotime($challenge['deadline'])); 
                            } else {
                                echo 'Pas de limite';
                            }
                            ?>
                        </span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-code"></i> Solutions:</strong><br>
                        <span class="badge bg-secondary mt-1"><?php echo count($submissions); ?> solution(s)</span>
                    </li>
                </ul>
            </div>
        </div>
        
        <!-- Actions pour le propriétaire -->
        <?php if(isset($_SESSION['user_id']) && ($challenge['user_id'] == $_SESSION['user_id'] || ($_SESSION['role'] ?? 'user') == 'admin')): ?>
            <div class="card shadow mb-4">
                <div class="card-header bg-warning">
                    <h5 class="mb-0"><i class="fas fa-cog"></i> Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=edit-challenge&id=<?php echo $challenge['id']; ?>" 
                           class="btn btn-warning">
                            <i class="fas fa-edit"></i> Modifier le défi
                        </a>
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=delete-challenge&id=<?php echo $challenge['id']; ?>" 
                           class="btn btn-danger"
                           onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce défi ? Toutes les solutions associées seront également supprimées.')">
                            <i class="fas fa-trash"></i> Supprimer le défi
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Lien retour -->
        <div class="text-center mt-3">
            <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenges" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Retour à la liste des défis
            </a>
        </div>
    </div>
</div>


<style>
.rounded-circle {
    object-fit: cover;
    border: 2px solid #fff;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>