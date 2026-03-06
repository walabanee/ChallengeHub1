<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row">
    <div class="col-md-12">
        <h1><i class="fas fa-search"></i> Rechercher des défis</h1>
        
        <!-- Formulaire de recherche -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Filtres de recherche</h5>
            </div>
            <div class="card-body">
                <form method="GET" action="<?php echo BASE_URL; ?>/public/index.php">
                    <input type="hidden" name="action" value="search">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="q" class="form-label">Mot-clé</label>
                            <input type="text" class="form-control" id="q" name="q" 
                                   value="<?php echo htmlspecialchars($_GET['q'] ?? ''); ?>" 
                                   placeholder="Rechercher par titre ou description...">
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="category" class="form-label">Catégorie</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Toutes les catégories</option>
                                <option value="Algorithmes" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Algorithmes') ? 'selected' : ''; ?>>Algorithmes</option>
                                <option value="Structures de données" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Structures de données') ? 'selected' : ''; ?>>Structures de données</option>
                                <option value="Web" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Web') ? 'selected' : ''; ?>>Web</option>
                                <option value="Mobile" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Mobile') ? 'selected' : ''; ?>>Mobile</option>
                                <option value="Base de données" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Base de données') ? 'selected' : ''; ?>>Base de données</option>
                                <option value="Sécurité" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Sécurité') ? 'selected' : ''; ?>>Sécurité</option>
                                <option value="IA" <?php echo (isset($_GET['category']) && $_GET['category'] == 'IA') ? 'selected' : ''; ?>>IA</option>
                                <option value="Jeux" <?php echo (isset($_GET['category']) && $_GET['category'] == 'Jeux') ? 'selected' : ''; ?>>Jeux</option>
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="difficulty" class="form-label">Difficulté</label>
                            <select class="form-select" id="difficulty" name="difficulty">
                                <option value="">Toutes les difficultés</option>
                                <option value="facile" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'facile') ? 'selected' : ''; ?>>Facile</option>
                                <option value="moyen" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'moyen') ? 'selected' : ''; ?>>Moyen</option>
                                <option value="difficile" <?php echo (isset($_GET['difficulty']) && $_GET['difficulty'] == 'difficile') ? 'selected' : ''; ?>>Difficile</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="sort" class="form-label">Trier par</label>
                            <select class="form-select" id="sort" name="sort">
                                <option value="recent" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'recent') ? 'selected' : ''; ?>>Plus récents</option>
                                <option value="popular" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'popular') ? 'selected' : ''; ?>>Plus populaires</option>
                                <option value="points" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'points') ? 'selected' : ''; ?>>Points (décroissant)</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i> Rechercher
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Résultats de la recherche -->
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0">
                    <i class="fas fa-list"></i> Résultats 
                    (<?php echo isset($challenges) ? count($challenges) : 0; ?> défis trouvés)
                </h5>
            </div>
            <div class="card-body">
                <?php if(empty($challenges)): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-4x text-muted mb-3"></i>
                        <h5>Aucun défi trouvé</h5>
                        <p class="text-muted">Essayez d'autres mots-clés ou filtres.</p>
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
                                    <?php else: ?>
                                        <div class="bg-light text-center py-4">
                                            <i class="fas fa-code fa-3x text-secondary"></i>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($challenge['title']); ?></h5>
                                        <p class="card-text"><?php echo substr(htmlspecialchars($challenge['description']), 0, 100); ?>...</p>
                                        
                                        <div class="mb-2">
                                            <span class="badge bg-primary"><?php echo htmlspecialchars($challenge['category']); ?></span>
                                            <span class="badge bg-<?php 
                                                echo $challenge['difficulty'] == 'facile' ? 'success' : 
                                                    ($challenge['difficulty'] == 'moyen' ? 'warning' : 'danger'); 
                                            ?>">
                                                <?php echo ucfirst($challenge['difficulty']); ?>
                                            </span>
                                            <span class="badge bg-info">
                                                <i class="fas fa-star"></i> <?php echo $challenge['points']; ?> pts
                                            </span>
                                        </div>
                                        
                                        <p class="text-muted small">
                                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($challenge['username']); ?>
                                            <br>
                                            <i class="fas fa-code"></i> <?php echo $challenge['submissions_count'] ?? 0; ?> solutions
                                        </p>
                                    </div>
                                    
                                    <div class="card-footer bg-white">
                                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenge&id=<?php echo $challenge['id']; ?>" 
                                           class="btn btn-outline-primary w-100">
                                            Voir le défi
                                        </a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>