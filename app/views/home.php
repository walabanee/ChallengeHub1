<?php require_once __DIR__ . '/layouts/header.php'; ?>

<div class="row align-items-center">
    <div class="col-lg-6">
        <h1 class="display-4 fw-bold">ChallengeHub</h1>
        <p class="lead">La plateforme collaborative pour les défis de programmation</p>
        <p>Rejoignez une communauté de développeurs, résolvez des défis, partagez vos solutions et progressez ensemble !</p>
        
        <?php if(!isset($_SESSION['user_id'])): ?>
            <div class="mt-4">
                <a href="/ChallengeHub/public/index.php?action=register" class="btn btn-primary btn-lg me-2">
                    <i class="fas fa-user-plus"></i> S'inscrire
                </a>
                <a href="/ChallengeHub/public/index.php?action=login" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-sign-in-alt"></i> Se connecter
                </a>
            </div>
        <?php else: ?>
            <div class="mt-4">
                <a href="/ChallengeHub/public/index.php?action=challenges" class="btn btn-primary btn-lg">
                    <i class="fas fa-tasks"></i> Voir les défis
                </a>
            </div>
        <?php endif; ?>
    </div>
    <div class="col-lg-6">
        <img src="https://images.unsplash.com/photo-1461749280684-dccba630e2f6" alt="Coding" class="img-fluid rounded shadow">
    </div>
</div>

<div class="row mt-5">
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                <h3>Défis variés</h3>
                <p>Algorithmes, structures de données, web, mobile, IA... Trouvez le défi qui vous correspond !</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-users fa-3x text-primary mb-3"></i>
                <h3>Communauté active</h3>
                <p>Commentez les solutions, votez pour les meilleures et apprenez des autres.</p>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body text-center">
                <i class="fas fa-chart-line fa-3x text-success mb-3"></i>
                <h3>Progressez</h3>
                <p>Gagnez des points, débloquez des badges et suivez votre progression.</p>
            </div>
        </div>
    </div>
</div>

<?php 

require_once __DIR__ . '/../models/Challenge.php';

$challengeModel = new Challenge();
$topChallenges = $challengeModel->getRanking();
?>

<?php if(!empty($topChallenges)): ?>
<div class="row mt-5">
    <h2 class="text-center mb-4">Défis populaires</h2>
    <?php foreach(array_slice($topChallenges, 0, 3) as $challenge): ?>
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <?php if($challenge['image']): ?>
                <img src="/ChallengeHub/public/uploads/<?php echo $challenge['image']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($challenge['title']); ?>">
            <?php endif; ?>
            <div class="card-body">
                <h5 class="card-title"><?php echo htmlspecialchars($challenge['title']); ?></h5>
                <p class="card-text"><?php echo substr(htmlspecialchars($challenge['description']), 0, 100); ?>...</p>
                <div class="d-flex justify-content-between align-items-center">
                    <span class="badge bg-primary"><?php echo $challenge['category']; ?></span>
                    <span class="badge bg-<?php echo $challenge['difficulty'] == 'facile' ? 'success' : ($challenge['difficulty'] == 'moyen' ? 'warning' : 'danger'); ?>">
                        <?php echo $challenge['difficulty']; ?>
                    </span>
                </div>
            </div>
            <div class="card-footer">
                <small class="text-muted">
                    <i class="fas fa-user"></i> <?php echo $challenge['username']; ?> |
                    <i class="fas fa-code"></i> <?php echo $challenge['solutions']; ?> solutions
                </small>
                <a href="/ChallengeHub/public/index.php?action=challenge&id=<?php echo $challenge['id']; ?>" class="btn btn-sm btn-outline-primary float-end">
                    Voir le défi
                </a>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php require_once __DIR__ . '/layouts/footer.php'; ?>