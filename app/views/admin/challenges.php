<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-tasks"></i> Gestion des défis (Admin)</h1>
            <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au tableau de bord
            </a>
        </div>
        
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Liste de tous les défis</h5>
            </div>
            <div class="card-body">
                <?php if(empty($challenges)): ?>
                    <div class="text-center py-4">
                        <p class="text-muted">Aucun défi trouvé.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Titre</th>
                                    <th>Auteur</th>
                                    <th>Catégorie</th>
                                    <th>Difficulté</th>
                                    <th>Points</th>
                                    <th>Solutions</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($challenges as $challenge): ?>
                                <tr>
                                    <td><?php echo $challenge['id']; ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenge&id=<?php echo $challenge['id']; ?>">
                                            <?php echo htmlspecialchars($challenge['title']); ?>
                                        </a>
                                    </td>
                                    <td><?php echo htmlspecialchars($challenge['username'] ?? 'Inconnu'); ?></td>
                                    <td><?php echo $challenge['category']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php 
                                            echo $challenge['difficulty'] == 'facile' ? 'success' : 
                                                ($challenge['difficulty'] == 'moyen' ? 'warning' : 'danger'); 
                                        ?>">
                                            <?php echo ucfirst($challenge['difficulty']); ?>
                                        </span>
                                    </td>
                                    <td><?php echo $challenge['points']; ?></td>
                                    <td><?php echo $challenge['submissions_count'] ?? 0; ?></td>
                                    <td><?php echo date('d/m/Y', strtotime($challenge['created_at'])); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=edit-challenge&id=<?php echo $challenge['id']; ?>" 
                                           class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin-delete-challenge&id=<?php echo $challenge['id']; ?>" 
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Supprimer ce défi ?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if(isset($totalPages) && $totalPages > 1): ?>
                    <nav>
                        <ul class="pagination justify-content-center">
                            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                            <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                <a class="page-link" href="?action=admin-challenges&page=<?php echo $i; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>