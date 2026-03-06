<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-tasks"></i> Défis de programmation</h1>
    <?php if(isset($_SESSION['user_id'])): ?>
     
        <a href="/ChallengeHub/public/index.php?action=create-challenge" class="btn btn-primary">
            <i class="fas fa-plus"></i> Créer un défi
        </a>
    <?php endif; ?>
</div>

<?php if(empty($challenges)): ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Aucun défi pour le moment.
        <?php if(isset($_SESSION['user_id'])): ?>
        
            <a href="/ChallengeHub/public/index.php?action=create-challenge">Soyez le premier à en créer un !</a>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="row">
        <?php foreach($challenges as $challenge): ?>
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($challenge['title']); ?></h5>
                        <p class="card-text"><?php echo substr(htmlspecialchars($challenge['description']), 0, 100); ?>...</p>
                        <div class="mb-2">
                            <span class="badge bg-primary"><?php echo $challenge['category']; ?></span>
                            <span class="badge bg-<?php echo $challenge['difficulty'] == 'facile' ? 'success' : ($challenge['difficulty'] == 'moyen' ? 'warning' : 'danger'); ?>">
                                <?php echo $challenge['difficulty']; ?>
                            </span>
                        </div>
                        <p class="text-muted small">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($challenge['username']); ?>
                            <br><i class="fas fa-code"></i> <?php echo $challenge['submissions_count']; ?> solutions
                        </p>
                    </div>
                    <div class="card-footer bg-white">
                        <a href="/ChallengeHub/public/index.php?action=challenge&id=<?php echo $challenge['id']; ?>" class="btn btn-outline-primary w-100">
                            Voir le défi
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>