<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-8">
        <!-- Détails de la solution -->
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Solution de <?php echo htmlspecialchars($submission['username'] ?? 'Anonyme'); ?></h4>
            </div>
            <div class="card-body">
                <h5>Défi: <?php echo htmlspecialchars($submission['challenge_title'] ?? ''); ?></h5>
                <hr>
                
                <div class="mb-3">
                    <strong>Langage:</strong> 
                    <span class="badge bg-info"><?php echo htmlspecialchars($submission['language'] ?? ''); ?></span>
                </div>
                
                <?php if(!empty($submission['github_repo'])): ?>
                    <div class="mb-3">
                        <strong>GitHub:</strong> 
                        <a href="<?php echo htmlspecialchars($submission['github_repo']); ?>" target="_blank">
                            <i class="fab fa-github"></i> Voir le code
                        </a>
                    </div>
                <?php endif; ?>
                
                <?php if(!empty($submission['demo_link'])): ?>
                    <div class="mb-3">
                        <strong>Démo:</strong> 
                        <a href="<?php echo htmlspecialchars($submission['demo_link']); ?>" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Voir la démo
                        </a>
                    </div>
                <?php endif; ?>
                
                <h5 class="mt-4">Code source</h5>
                <pre class="bg-dark text-light p-3 rounded" style="max-height: 400px; overflow: auto;"><code><?php echo htmlspecialchars($submission['code'] ?? ''); ?></code></pre>
                
                <h5 class="mt-4">Explication</h5>
                <div class="bg-light p-3 rounded">
                    <?php echo nl2br(htmlspecialchars($submission['explanation'] ?? '')); ?>
                </div>
                
                <div class="text-muted mt-3">
                    <small>Soumis le <?php echo date('d/m/Y à H:i', strtotime($submission['created_at'] ?? 'now')); ?></small>
                </div>
            </div>
        </div>
        
        <!-- Section commentaires -->
        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-comments"></i> Commentaires (<?php echo isset($comments) ? count($comments) : 0; ?>)</h5>
            </div>
            <div class="card-body">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <!-- Formulaire pour ajouter un commentaire -->
                    <form method="POST" action="<?php echo BASE_URL; ?>/public/index.php?action=add-comment" class="mb-4 border-bottom pb-4">
                        <input type="hidden" name="submission_id" value="<?php echo $submission['id']; ?>">
                        <div class="mb-3">
                            <label for="content" class="form-label fw-bold">Ajouter un commentaire</label>
                            <textarea class="form-control" id="content" name="content" rows="3" 
                                      placeholder="Écrivez votre commentaire ici..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Commenter
                        </button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-info mb-4">
                        <i class="fas fa-info-circle"></i> 
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=login">Connectez-vous</a> pour ajouter un commentaire.
                    </div>
                <?php endif; ?>
                
                <!-- Liste des commentaires -->
                <?php if(empty($comments)): ?>
                    <div class="text-center py-4">
                        <i class="fas fa-comment-slash fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Aucun commentaire pour le moment.</p>
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <p class="text-muted">Soyez le premier à commenter cette solution !</p>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="comments-list">
                        <?php foreach($comments as $comment): ?>
                            <div class="d-flex mb-4">
                                <div class="flex-shrink-0">
                                    <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $comment['avatar'] ?? 'default-avatar.png'; ?>" 
                                         class="rounded-circle" width="50" height="50" 
                                         alt="<?php echo htmlspecialchars($comment['username']); ?>">
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <div class="bg-light p-3 rounded">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <strong><?php echo htmlspecialchars($comment['username']); ?></strong>
                                                <small class="text-muted ms-2">
                                                    <i class="far fa-clock"></i> 
                                                    <?php echo date('d/m/Y H:i', strtotime($comment['created_at'])); ?>
                                                </small>
                                            </div>
                                            <?php if(isset($_SESSION['user_id']) && ($_SESSION['user_id'] == $comment['user_id'] || ($_SESSION['role'] ?? 'user') == 'admin')): ?>
                                                <a href="<?php echo BASE_URL; ?>/public/index.php?action=delete-comment&id=<?php echo $comment['id']; ?>" 
                                                   class="btn btn-sm btn-outline-danger"
                                                   onclick="return confirm('Supprimer ce commentaire ?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                        <p class="mb-0"><?php echo nl2br(htmlspecialchars($comment['content'])); ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Sidebar avec votes et informations -->
    <div class="col-md-4">

        <div class="card shadow mb-4">
            <div class="card-header bg-warning">
                <h5 class="mb-0"><i class="fas fa-heart"></i> Votes</h5>
            </div>
            <div class="card-body text-center">
                <h2 class="display-4" id="voteCount"><?php echo $voteCount ?? 0; ?></h2>
                <p>votes</p>
                
                <?php if(isset($_SESSION['user_id'])): ?>
                    <?php if($_SESSION['user_id'] == $submission['user_id']): ?>
                        <p class="text-muted"><i class="fas fa-info-circle"></i> Vous ne pouvez pas voter pour votre propre solution</p>
                    <?php else: ?>
                        <button class="btn btn-<?php echo (isset($userVoted) && $userVoted) ? 'danger' : 'success'; ?> btn-lg" 
                                id="voteBtn" 
                                data-submission="<?php echo $submission['id']; ?>">
                            <i class="fas fa-heart"></i> 
                            <?php echo (isset($userVoted) && $userVoted) ? 'Retirer mon vote' : 'Voter pour cette solution'; ?>
                        </button>
                    <?php endif; ?>
                <?php else: ?>
                    <a href="<?php echo BASE_URL; ?>/public/index.php?action=login" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Connectez-vous pour voter
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Informations sur l'auteur -->
        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-user"></i> À propos de l'auteur</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $submission['avatar'] ?? 'default-avatar.png'; ?>" 
                         class="rounded-circle" width="80" height="80" 
                         alt="<?php echo htmlspecialchars($submission['username']); ?>">
                    <h5 class="mt-2"><?php echo htmlspecialchars($submission['username']); ?></h5>
                </div>
                <hr>
                <div class="d-flex justify-content-between">
                    <span><i class="fas fa-code"></i> Solutions:</span>
                    <span class="badge bg-primary">À venir</span>
                </div>
            </div>
        </div>
        
        <!-- Boutons d'action pour le propriétaire -->
        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $submission['user_id']): ?>
            <div class="d-grid gap-2">
                <a href="<?php echo BASE_URL; ?>/public/index.php?action=edit-submission&id=<?php echo $submission['id']; ?>" 
                   class="btn btn-warning">
                    <i class="fas fa-edit"></i> Modifier ma solution
                </a>
                <a href="<?php echo BASE_URL; ?>/public/index.php?action=delete-submission&id=<?php echo $submission['id']; ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette solution ? Cette action est irréversible.')">
                    <i class="fas fa-trash"></i> Supprimer ma solution
                </a>
            </div>
        <?php endif; ?>
        
        <!-- Lien retour au défi -->
        <div class="mt-3 text-center">
            <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenge&id=<?php echo $submission['challenge_id']; ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left"></i> Retour au défi
            </a>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('#voteBtn').click(function() {
        let submissionId = $(this).data('submission');
        let button = $(this);
        let action = button.hasClass('btn-success') ? 'add' : 'remove';
        
        $.ajax({
            url: '<?php echo BASE_URL; ?>/public/index.php?action=vote',
            method: 'POST',
            data: {
                submission_id: submissionId,
                action: action
            },
            dataType: 'json',
            success: function(response) {
                if(response.success) {
                    $('#voteCount').text(response.count);
                    
                    if(action == 'add') {
                        button.removeClass('btn-success').addClass('btn-danger')
                              .html('<i class="fas fa-heart"></i> Retirer mon vote');
                    } else {
                        button.removeClass('btn-danger').addClass('btn-success')
                              .html('<i class="fas fa-heart"></i> Voter pour cette solution');
                    }
                    
                    // Animation du compteur
                    $('#voteCount').css('animation', 'heartBeat 0.3s ease-in-out');
                    setTimeout(function() {
                        $('#voteCount').css('animation', '');
                    }, 300);
                } else {
                    alert('Erreur: ' + (response.error || 'Action impossible'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Erreur AJAX:', error);
                console.error('Réponse:', xhr.responseText);
                alert('Erreur lors du vote. Vérifiez la console pour plus de détails.');
            }
        });
    });
});
</script>

<style>
@keyframes heartBeat {
    0% { transform: scale(1); }
    50% { transform: scale(1.2); }
    100% { transform: scale(1); }
}

.comments-list {
    max-height: 500px;
    overflow-y: auto;
    padding-right: 10px;
}

.comments-list::-webkit-scrollbar {
    width: 5px;
}

.comments-list::-webkit-scrollbar-track {
    background: #f1f1f1;
}

.comments-list::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 5px;
}

.comments-list::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>