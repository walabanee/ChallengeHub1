<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <h1><i class="fas fa-trophy"></i> Mes défis</h1>
        <hr>
        
        <?php if(empty($challenges)): ?>
            <div class="text-center py-5">
                <i class="fas fa-tasks fa-4x text-muted mb-3"></i>
                <h3>Vous n'avez créé aucun défi</h3>
                <p class="text-muted">Commencez par créer votre premier défi !</p>
                <a href="<?php echo BASE_URL; ?>/public/index.php?action=create-challenge" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Créer un défi
                </a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach($challenges as $challenge): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <?php if(!empty($challenge['image'])): ?>
                                <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $challenge['image']; ?>" 
                                     class="card-img-top" alt="<?php echo htmlspecialchars($challenge['title']); ?>"
                                     style="height: 150px; object-fit: cover;">
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($challenge['title']); ?></h5>
                                <p class="card-text"><?php echo substr(htmlspecialchars($challenge['description']), 0, 100); ?>...</p>
                                
                                <div class="mb-2">
                                    <span class="badge bg-primary"><?php echo $challenge['category']; ?></span>
                                    <span class="badge bg-<?php echo $challenge['difficulty'] == 'facile' ? 'success' : ($challenge['difficulty'] == 'moyen' ? 'warning' : 'danger'); ?>">
                                        <?php echo ucfirst($challenge['difficulty']); ?>
                                    </span>
                                    <span class="badge bg-info">
                                        <i class="fas fa-code"></i> <?php echo $challenge['submissions_count']; ?> solutions
                                    </span>
                                </div>
                            </div>
                            
                            <div class="card-footer bg-white">
                                <div class="btn-group w-100">
                                    <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenge&id=<?php echo $challenge['id']; ?>" 
                                       class="btn btn-outline-primary">
                                        Voir
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/public/index.php?action=edit-challenge&id=<?php echo $challenge['id']; ?>" 
                                       class="btn btn-outline-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/public/index.php?action=delete-challenge&id=<?php echo $challenge['id']; ?>" 
                                       class="btn btn-outline-danger"
                                       onclick="return confirm('Supprimer ce défi ?')">
                                        <i class="fas fa-trash"></i>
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

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>