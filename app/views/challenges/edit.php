<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0"><i class="fas fa-edit"></i> Modifier le défi</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre</label>
                        <input type="text" class="form-control" id="title" name="title" 
                               value="<?php echo htmlspecialchars($challenge['title']); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3" required><?php echo htmlspecialchars($challenge['description']); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="problem_statement" class="form-label">Énoncé du problème</label>
                        <textarea class="form-control" id="problem_statement" name="problem_statement" rows="5" required><?php echo htmlspecialchars($challenge['problem_statement']); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="examples" class="form-label">Exemples</label>
                        <textarea class="form-control" id="examples" name="examples" rows="3"><?php echo htmlspecialchars($challenge['examples'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="constraints" class="form-label">Contraintes</label>
                        <textarea class="form-control" id="constraints" name="constraints" rows="2"><?php echo htmlspecialchars($challenge['constraints'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Catégorie</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="Algorithmes" <?php echo $challenge['category'] == 'Algorithmes' ? 'selected' : ''; ?>>Algorithmes</option>
                                <option value="Web" <?php echo $challenge['category'] == 'Web' ? 'selected' : ''; ?>>Web</option>
                                <option value="Mobile" <?php echo $challenge['category'] == 'Mobile' ? 'selected' : ''; ?>>Mobile</option>
                                <option value="Base de données" <?php echo $challenge['category'] == 'Base de données' ? 'selected' : ''; ?>>Base de données</option>
                                <option value="Sécurité" <?php echo $challenge['category'] == 'Sécurité' ? 'selected' : ''; ?>>Sécurité</option>
                                <option value="IA" <?php echo $challenge['category'] == 'IA' ? 'selected' : ''; ?>>IA</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="difficulty" class="form-label">Difficulté</label>
                            <select class="form-select" id="difficulty" name="difficulty" required>
                                <option value="facile" <?php echo $challenge['difficulty'] == 'facile' ? 'selected' : ''; ?>>Facile</option>
                                <option value="moyen" <?php echo $challenge['difficulty'] == 'moyen' ? 'selected' : ''; ?>>Moyen</option>
                                <option value="difficile" <?php echo $challenge['difficulty'] == 'difficile' ? 'selected' : ''; ?>>Difficile</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="points" class="form-label">Points</label>
                            <input type="number" class="form-control" id="points" name="points" 
                                   value="<?php echo $challenge['points']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Date limite</label>
                            <input type="date" class="form-control" id="deadline" name="deadline" 
                                   value="<?php echo $challenge['deadline']; ?>">
                        </div>
                    </div>
                    
                    <?php if($challenge['image']): ?>
                        <div class="mb-3">
                            <label class="form-label">Image actuelle</label><br>
                            <img src="<?php echo BASE_URL; ?>/public/uploads/<?php echo $challenge['image']; ?>" width="200" class="mb-2">
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="image" class="form-label">Nouvelle image (optionnel)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                    </div>
                    
                    <button type="submit" class="btn btn-warning">Mettre à jour</button>
                    <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenge&id=<?php echo $challenge['id']; ?>" class="btn btn-secondary">Annuler</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
