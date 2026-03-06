<?php require_once __DIR__ . '/layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-trophy" style="color: #a371f7;"></i> Classement des solutions</h1>
            <div>
                <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenges" class="btn btn-outline-secondary">
                    <i class="fas fa-tasks"></i> Voir les défis
                </a>
            </div>
        </div>
        
        <!-- Filtres -->
        <div class="card shadow mb-4">
            <div class="card-header bg-secondary">
                <h5 class="mb-0"><i class="fas fa-filter"></i> Filtres</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="<?php echo BASE_URL; ?>/public/index.php" class="row g-3">
                    <input type="hidden" name="action" value="ranking">
                    
                    <div class="col-md-4">
                        <label for="category" class="form-label">Catégorie</label>
                        <select class="form-select" id="category" name="category">
                            <option value="">Toutes les catégories</option>
                            <option value="Algorithmes">Algorithmes</option>
                            <option value="Structures de données">Structures de données</option>
                            <option value="Web">Web</option>
                            <option value="Mobile">Mobile</option>
                            <option value="Base de données">Base de données</option>
                            <option value="Sécurité">Sécurité</option>
                            <option value="IA">IA</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="language" class="form-label">Langage</label>
                        <select class="form-select" id="language" name="language">
                            <option value="">Tous les langages</option>
                            <option value="PHP">PHP</option>
                            <option value="JavaScript">JavaScript</option>
                            <option value="Python">Python</option>
                            <option value="Java">Java</option>
                            <option value="C#">C#</option>
                            <option value="C++">C++</option>
                        </select>
                    </div>
                    
                    <div class="col-md-4">
                        <label for="period" class="form-label">Période</label>
                        <select class="form-select" id="period" name="period">
                            <option value="all">Tout temps</option>
                            <option value="week">Cette semaine</option>
                            <option value="month">Ce mois</option>
                            <option value="year">Cette année</option>
                        </select>
                    </div>
                    
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Appliquer les filtres
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Classement -->
        <div class="card shadow">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-list-ol"></i> Top solutions</h5>
                <span class="badge bg-light text-dark">Mis à jour en temps réel</span>
            </div>
            <div class="card-body">
                <?php if(empty($rankings)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-trophy fa-4x text-muted mb-3"></i>
                        <p class="text-muted">Aucune solution trouvée pour le moment.</p>
                        <p class="text-muted">Soyez le premier à soumettre une solution !</p>
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenges" class="btn btn-primary mt-3">
                            <i class="fas fa-tasks"></i> Voir les défis
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Podium pour le top 3 -->
                    <?php if(isset($rankings[0])): ?>
                    <div class="row mb-5">
                        <div class="col-md-4">
                            <div class="podium-card silver text-center">
                                <div class="podium-rank">2</div>
                                <?php if(isset($rankings[1])): ?>
                                <div class="podium-content">
                                    <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $rankings[1]['avatar'] ?? 'default-avatar.png'; ?>" 
                                         class="rounded-circle mb-2" width="80" height="80">
                                    <h5><?php echo htmlspecialchars($rankings[1]['username']); ?></h5>
                                    <p class="mb-1"><?php echo htmlspecialchars($rankings[1]['challenge_title']); ?></p>
                                    <div class="podium-votes">
                                        <i class="fas fa-heart text-danger"></i> <?php echo $rankings[1]['votes_count']; ?> votes
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="podium-card gold text-center">
                                <div class="podium-rank">1</div>
                                <?php if(isset($rankings[0])): ?>
                                <div class="podium-content">
                                    <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $rankings[0]['avatar'] ?? 'default-avatar.png'; ?>" 
                                         class="rounded-circle mb-2" width="100" height="100">
                                    <h4><?php echo htmlspecialchars($rankings[0]['username']); ?></h4>
                                    <p class="mb-1"><?php echo htmlspecialchars($rankings[0]['challenge_title']); ?></p>
                                    <div class="podium-votes">
                                        <i class="fas fa-heart text-danger"></i> <?php echo $rankings[0]['votes_count']; ?> votes
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="podium-card bronze text-center">
                                <div class="podium-rank">3</div>
                                <?php if(isset($rankings[2])): ?>
                                <div class="podium-content">
                                    <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $rankings[2]['avatar'] ?? 'default-avatar.png'; ?>" 
                                         class="rounded-circle mb-2" width="80" height="80">
                                    <h5><?php echo htmlspecialchars($rankings[2]['username']); ?></h5>
                                    <p class="mb-1"><?php echo htmlspecialchars($rankings[2]['challenge_title']); ?></p>
                                    <div class="podium-votes">
                                        <i class="fas fa-heart text-danger"></i> <?php echo $rankings[2]['votes_count']; ?> votes
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Tableau du classement complet -->
                    <div class="table-responsive">
                        <table class="table table-hover ranking-table">
                            <thead>
                                <tr>
                                    <th>Rang</th>
                                    <th>Solution</th>
                                    <th>Auteur</th>
                                    <th>Défi</th>
                                    <th>Langage</th>
                                    <th>Votes</th>
                                    <th>Commentaires</th>
                                    <th>Date</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($rankings as $index => $solution): ?>
                                <tr class="<?php 
                                    if($index == 0) echo 'rank-1';
                                    elseif($index == 1) echo 'rank-2';
                                    elseif($index == 2) echo 'rank-3';
                                ?>">
                                    <td class="rank-cell">
                                        <?php if($index < 3): ?>
                                            <span class="rank-badge rank-<?php echo $index + 1; ?>">
                                                <?php echo $index + 1; ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="rank-number"><?php echo $index + 1; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $solution['avatar'] ?? 'default-avatar.png'; ?>" 
                                                 class="rounded-circle me-2" width="30" height="30">
                                            <div>
                                                <strong><?php echo htmlspecialchars(substr($solution['explanation'] ?? '', 0, 50)); ?>...</strong>
                                            </div>
                                        </div>
                                    </td>
                                    <td><?php echo htmlspecialchars($solution['username']); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenge&id=<?php echo $solution['challenge_id']; ?>">
                                            <?php echo htmlspecialchars($solution['challenge_title']); ?>
                                        </a>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?php echo $solution['language']; ?></span>
                                    </td>
                                    <td>
                                        <span class="vote-count">
                                            <i class="fas fa-heart text-danger"></i> 
                                            <?php echo $solution['votes_count']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <i class="fas fa-comment text-muted"></i> 
                                        <?php echo $solution['comments_count'] ?? 0; ?>
                                    </td>
                                    <td><?php echo date('d/m/Y', strtotime($solution['created_at'])); ?></td>
                                    <td>
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=submission&id=<?php echo $solution['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i> Voir
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    <?php if(isset($totalPages) && $totalPages > 1): ?>
                    <nav class="mt-4">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?action=ranking&page=<?php echo $page - 1; ?>&category=<?php echo $_GET['category'] ?? ''; ?>&language=<?php echo $_GET['language'] ?? ''; ?>&period=<?php echo $_GET['period'] ?? ''; ?>">
                                    <span aria-hidden="true">&laquo;</span>
                                </a>
                            </li>
                            
                            <?php for($i = 1; $i <= $totalPages; $i++): ?>
                                <?php if($i >= $page - 2 && $i <= $page + 2): ?>
                                    <li class="page-item <?php echo ($page == $i) ? 'active' : ''; ?>">
                                        <a class="page-link" href="?action=ranking&page=<?php echo $i; ?>&category=<?php echo $_GET['category'] ?? ''; ?>&language=<?php echo $_GET['language'] ?? ''; ?>&period=<?php echo $_GET['period'] ?? ''; ?>">
                                            <?php echo $i; ?>
                                        </a>
                                    </li>
                                <?php endif; ?>
                            <?php endfor; ?>
                            
                            <li class="page-item <?php echo ($page >= $totalPages) ? 'disabled' : ''; ?>">
                                <a class="page-link" href="?action=ranking&page=<?php echo $page + 1; ?>&category=<?php echo $_GET['category'] ?? ''; ?>&language=<?php echo $_GET['language'] ?? ''; ?>&period=<?php echo $_GET['period'] ?? ''; ?>">
                                    <span aria-hidden="true">&raquo;</span>
                                </a>
                            </li>
                        </ul>
                    </nav>
                    <?php endif; ?>
                    
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Styles pour le classement -->
<style>
.podium-card {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 2rem 1rem;
    position: relative;
    height: 100%;
    transition: var(--transition);
}

.podium-card:hover {
    transform: translateY(-5px);
    box-shadow: var(--shadow-md);
}

.podium-card.gold {
    background: linear-gradient(145deg, #2a1c4a, #1f1a3a);
    border-color: #a371f7;
}

.podium-card.silver {
    background: linear-gradient(145deg, #1f242b, #1a1e24);
}

.podium-card.bronze {
    background: linear-gradient(145deg, #1a1e24, #161b22);
}

.podium-rank {
    position: absolute;
    top: 10px;
    left: 10px;
    font-size: 3rem;
    font-weight: bold;
    opacity: 0.2;
    color: var(--primary);
}

.podium-content {
    position: relative;
    z-index: 2;
}

.podium-content img {
    border: 3px solid var(--primary);
    object-fit: cover;
}

.podium-votes {
    font-size: 1.2rem;
    font-weight: 600;
    margin-top: 0.5rem;
}

.ranking-table tr.rank-1 {
    background-color: rgba(163, 113, 247, 0.15);
}

.ranking-table tr.rank-2 {
    background-color: rgba(163, 113, 247, 0.1);
}

.ranking-table tr.rank-3 {
    background-color: rgba(163, 113, 247, 0.05);
}

.rank-badge {
    display: inline-block;
    width: 30px;
    height: 30px;
    line-height: 30px;
    text-align: center;
    border-radius: 50%;
    font-weight: bold;
}

.rank-badge.rank-1 {
    background: linear-gradient(135deg, #ffd700, #ffed4e);
    color: #000;
}

.rank-badge.rank-2 {
    background: linear-gradient(135deg, #c0c0c0, #e0e0e0);
    color: #000;
}

.rank-badge.rank-3 {
    background: linear-gradient(135deg, #cd7f32, #e69b5c);
    color: #000;
}

.rank-number {
    font-weight: 600;
    color: var(--text-secondary);
}

.rank-cell {
    width: 50px;
    text-align: center;
}

.vote-count {
    font-weight: 600;
    color: var(--danger);
}
</style>


<?php require_once __DIR__ . '/layouts/footer.php'; ?>