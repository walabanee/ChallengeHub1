<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <h1><i class="fas fa-code"></i> Mes solutions</h1>
        <hr>
        
        <?php if(empty($submissions)): ?>
            <div class="text-center py-5">
                <i class="fas fa-code fa-4x text-muted mb-3"></i>
                <h3>Vous n'avez soumis aucune solution</h3>
                <p class="text-muted">Parcourez les défis et soumettez votre première solution !</p>
                <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenges" class="btn btn-primary">
                    <i class="fas fa-tasks"></i> Voir les défis
                </a>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Défi</th>
                            <th>Langage</th>
                            <th>Votes</th>
                            <th>Commentaires</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($submissions as $submission): ?>
                            <tr>
                                <td>
                                    <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenge&id=<?php echo $submission['challenge_id']; ?>">
                                        <?php echo htmlspecialchars($submission['challenge_title']); ?>
                                    </a>
                                </td>
                                <td><span class="badge bg-info"><?php echo $submission['language']; ?></span></td>
                                <td><span class="badge bg-danger"><?php echo $submission['votes_count'] ?? 0; ?></span></td>
                                <td><span class="badge bg-secondary"><?php echo $submission['comments_count'] ?? 0; ?></span></td>
                                <td><?php echo date('d/m/Y', strtotime($submission['created_at'])); ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=submission&id=<?php echo $submission['id']; ?>" 
                                           class="btn btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=edit-submission&id=<?php echo $submission['id']; ?>" 
                                           class="btn btn-outline-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=delete-submission&id=<?php echo $submission['id']; ?>" 
                                           class="btn btn-outline-danger"
                                           onclick="return confirm('Supprimer cette solution ?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>