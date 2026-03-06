<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <h1><i class="fas fa-crown"></i> Tableau de bord administrateur</h1>
        <hr>
        
        <!-- Statistiques générales -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5>Utilisateurs</h5>
                        <h2><?php echo $stats['users']['total']; ?></h2>
                        <small>+<?php echo $stats['users']['new_this_week']; ?> cette semaine</small>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5>Défis</h5>
                        <h2><?php echo $stats['challenges']['total']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5>Solutions</h5>
                        <h2><?php echo $stats['submissions']['total']; ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5>Commentaires</h5>
                        <h2><?php echo $stats['comments']; ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menu admin -->
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-dark text-white">
                        <h5>Gestion</h5>
                    </div>
                    <div class="card-body">
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin-users" class="btn btn-outline-primary">
                            <i class="fas fa-users"></i> Gérer les utilisateurs
                        </a>
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin-challenges" class="btn btn-outline-success">
                            <i class="fas fa-tasks"></i> Gérer les défis
                        </a>
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=admin-submissions" class="btn btn-outline-info">
                            <i class="fas fa-code"></i> Gérer les solutions
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activités récentes -->
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-secondary text-white">
                        <h5>Activités récentes</h5>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Type</th>
                                    <th>Détail</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recentActivities as $activity): ?>
                                <tr>
                                    <td>
                                        <?php if($activity['type'] == 'user'): ?>
                                            <span class="badge bg-primary">Utilisateur</span>
                                        <?php elseif($activity['type'] == 'challenge'): ?>
                                            <span class="badge bg-success">Défi</span>
                                        <?php elseif($activity['type'] == 'submission'): ?>
                                            <span class="badge bg-info">Solution</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($activity['title']); ?></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($activity['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>