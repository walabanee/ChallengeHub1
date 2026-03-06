<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-code"></i> Gestion des solutions (Admin)</h1>
            <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au tableau de bord
            </a>
        </div>
        
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Liste de toutes les solutions</h5>
            </div>
            <div class="card-body">
                <?php if(empty($submissions)): ?>
                    <div class="text-center py-4">
                        <p class="text-muted">Aucune solution trouvée.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Auteur</th>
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
                                    <td><?php echo $submission['id']; ?></td>
                                    <td><?php echo htmlspecialchars($submission['username']); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenge&id=<?php echo $submission['challenge_id']; ?>">
                                            <?php echo htmlspecialchars($submission['challenge_title']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo $submission['language']; ?></td>
                                    <td><?php echo $submission['votes_count'] ?? 0; ?></td>
                                    <td><?php echo $submission['comments_count'] ?? 0; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($submission['created_at'])); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=submission&id=<?php echo $submission['id']; ?>" 
                                           class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin-delete-submission&id=<?php echo $submission['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Supprimer cette solution ?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>