<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-users"></i> Gestion des utilisateurs (Admin)</h1>
            <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au tableau de bord
            </a>
        </div>
        
        <div class="card shadow">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list"></i> Liste de tous les utilisateurs</h5>
                <span class="badge bg-light text-dark">Total: <?php echo $totalUsers ?? 0; ?> utilisateurs</span>
            </div>
            <div class="card-body">
                <?php if(empty($users)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-users-slash fa-4x text-muted mb-3"></i>
                        <p class="text-muted">Aucun utilisateur trouvé.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Avatar</th>
                                    <th>Nom d'utilisateur</th>
                                    <th>Email</th>
                                    <th>Rôle</th>
                                    <th>Bio</th>
                                    <th>GitHub</th>
                                    <th>Compétences</th>
                                    <th>Score</th>
                                    <th>Inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($users as $user): ?>
                                <tr>
                                    <td><?php echo $user['id']; ?></td>
                                    <td>
                                        <?php 
                                        $avatarPath = !empty($user['avatar']) ? $user['avatar'] : 'default-avatar.png';
                                        ?>
                                        <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $avatarPath; ?>" 
                                             width="40" height="40" class="rounded-circle"
                                             style="object-fit: cover; border: 2px solid #ddd;"
                                             onerror="this.src='<?php echo BASE_URL; ?>/public/uploads/default-avatar.png'"
                                             alt="Avatar">
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($user['username']); ?></strong>
                                    </td>
                                    <td>
                                        <a href="mailto:<?php echo htmlspecialchars($user['email']); ?>">
                                            <?php echo htmlspecialchars($user['email']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <?php if($user['role'] == 'admin'): ?>
                                            <span class="badge bg-danger">
                                                <i class="fas fa-crown"></i> Admin
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-user"></i> User
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $bio = $user['bio'] ?? 'Non renseigné';
                                        echo strlen($bio) > 30 ? substr(htmlspecialchars($bio), 0, 30) . '...' : htmlspecialchars($bio);
                                        ?>
                                    </td>
                                    <td>
                                        <?php if(!empty($user['github'])): ?>
                                            <a href="<?php echo htmlspecialchars($user['github']); ?>" target="_blank">
                                                <i class="fab fa-github"></i> GitHub
                                            </a>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php 
                                        $skills = $user['skills'] ?? '';
                                        echo strlen($skills) > 20 ? substr(htmlspecialchars($skills), 0, 20) . '...' : htmlspecialchars($skills);
                                        ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            <i class="fas fa-star"></i> <?php echo $user['score'] ?? 0; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                                        <br>
                                        <small class="text-muted"><?php echo date('H:i', strtotime($user['created_at'])); ?></small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="<?php echo BASE_URL; ?>/public/index.php?action=profile&id=<?php echo $user['id']; ?>" 
                                               class="btn btn-info" title="Voir le profil">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin-edit-user&id=<?php echo $user['id']; ?>" 
                                               class="btn btn-warning" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if($user['role'] != 'admin'): ?>
                                                <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin-delete-user&id=<?php echo $user['id']; ?>" 
                                                   class="btn btn-danger" title="Supprimer"
                                                   onclick="return confirm('Êtes-vous sûr de vouloir supprimer l\'utilisateur <?php echo htmlspecialchars($user['username']); ?> ? Cette action est irréversible.')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            <?php else: ?>
                                                <button class="btn btn-secondary" disabled title="Impossible de supprimer un admin">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if(isset($totalPages) && $totalPages > 1): ?>
                    <nav aria-label="Page navigation" class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?action=admin-users&page=<?php echo $page - 1; ?>" aria-label="Précédent">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            
                            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if($i >= $page - 2 && $i <= $page + 2): ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?action=admin-users&page=<?php echo $i; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php elseif($i == $page - 3 || $i == $page + 3): ?>
                                    <li class="page-item disabled">
                                        <span class="page-link">...</span>
                                    </li>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?action=admin-users&page=<?php echo $page + 1; ?>" aria-label="Suivant">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                    <?php endif; ?>
                    
                    <!-- Résumé de pagination -->
                    <?php if(isset($totalUsers) && $totalUsers > 0): ?>
                    <div class="text-center text-muted mt-2">
                        <small>
                            Affichage de <?php echo ($page - 1) * 20 + 1; ?> 
                            à <?php echo min($page * 20, $totalUsers); ?> 
                            sur <?php echo $totalUsers; ?> utilisateurs
                        </small>
                    </div>
                    <?php endif; ?>
                    
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<style>
.table td {
    vertical-align: middle;
}
.btn-group .btn {
    margin: 0 2px;
}
.badge {
    font-size: 0.85rem;
    padding: 0.4rem 0.6rem;
}
.page-link {
    color: #0d6efd;
}
.page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
</style>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>