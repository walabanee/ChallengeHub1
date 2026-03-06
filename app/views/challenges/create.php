<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-plus-circle"></i> Créer un nouveau défi</h4>
            </div>
            <div class="card-body">
                <form method="POST" enctype="multipart/form-data">
                    <!-- Titre -->
                    <div class="mb-3">
                        <label for="title" class="form-label">Titre</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                        <small class="text-muted">Donnez un titre clair à votre défi</small>
                    </div>
                    
                    <!-- Description courte -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Description courte</label>
                        <textarea class="form-control" id="description" name="description" rows="2" required></textarea>
                        <small class="text-muted">Un résumé court du défi (1-2 phrases)</small>
                    </div>
                    
                    <!--  ÉNONCÉ DU PROBLÈME  -->
                    <div class="mb-3">
                        <label for="problem_statement" class="form-label">Énoncé du problème</label>
                        <textarea class="form-control" id="problem_statement" name="problem_statement" rows="5" required></textarea>
                        <small class="text-muted">Description détaillée du problème à résoudre, avec explications et contexte</small>
                    </div>
                    
                    <!-- Exemples (optionnel) -->
                    <div class="mb-3">
                        <label for="examples" class="form-label">Exemples (optionnel)</label>
                        <textarea class="form-control" id="examples" name="examples" rows="3" placeholder="Exemple 1:
Entrée: [1, 2, 3]
Sortie: 6

Exemple 2:
Entrée: [4, 5, 6]
Sortie: 15"></textarea>
                        <small class="text-muted">Donnez des exemples d'entrée/sortie</small>
                    </div>
                    
                    <!-- Contraintes (optionnel) -->
                    <div class="mb-3">
                        <label for="constraints" class="form-label">Contraintes (optionnel)</label>
                        <textarea class="form-control" id="constraints" name="constraints" rows="2" placeholder="1 ≤ arr.length ≤ 1000
-10^6 ≤ arr[i] ≤ 10^6"></textarea>
                        <small class="text-muted">Spécifiez les limites et contraintes</small>
                    </div>
                    
                    <!-- Catégorie et Difficulté -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category" class="form-label">Catégorie</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="">Choisir une catégorie</option>
                                <option value="Algorithmes">Algorithmes</option>
                                <option value="Structures de données">Structures de données</option>
                                <option value="Web">Développement Web</option>
                                <option value="Mobile">Mobile</option>
                                <option value="Base de données">Base de données</option>
                                <option value="Sécurité">Sécurité</option>
                                <option value="IA">Intelligence Artificielle</option>
                                <option value="Jeux">Jeux</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="difficulty" class="form-label">Difficulté</label>
                            <select class="form-select" id="difficulty" name="difficulty" required>
                                <option value="facile">Facile</option>
                                <option value="moyen" selected>Moyen</option>
                                <option value="difficile">Difficile</option>
                            </select>
                        </div>
                    </div>
                    
                    <!-- Points et Date limite -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="points" class="form-label">Points</label>
                            <input type="number" class="form-control" id="points" name="points" min="10" max="1000" value="100" required>
                            <small class="text-muted">Points attribués pour la résolution</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="deadline" class="form-label">Date limite</label>
                            <input type="date" class="form-control" id="deadline" name="deadline">
                            <small class="text-muted">Optionnel - laissez vide si pas de limite</small>
                        </div>
                    </div>
                    
                    <!-- Image -->
                    <div class="mb-3">
                        <label for="image" class="form-label">Image d'illustration (optionnel)</label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*">
                        <small class="text-muted">Formats acceptés: JPG, JPEG, PNG, GIF</small>
                    </div>
                    
                    <hr>
                    
                    <!-- Boutons -->
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check"></i> Créer le défi
                        </button>
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=challenges" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>