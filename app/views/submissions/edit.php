<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h4 class="mb-0"><i class="fas fa-edit"></i> Modifier ma solution</h4>
            </div>
            <div class="card-body">
                <?php if(isset($_SESSION['errors'])): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach($_SESSION['errors'] as $error): ?>
                                <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                            <?php unset($_SESSION['errors']); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo BASE_URL; ?>/public/index.php?action=edit-submission&id=<?php echo $submission['id']; ?>">
                    <div class="mb-3">
                        <label for="language" class="form-label">Langage de programmation</label>
                        <select class="form-select" id="language" name="language" required>
                            <option value="">Choisir un langage</option>
                            <option value="PHP" <?php echo ($submission['language'] ?? '') == 'PHP' ? 'selected' : ''; ?>>PHP</option>
                            <option value="JavaScript" <?php echo ($submission['language'] ?? '') == 'JavaScript' ? 'selected' : ''; ?>>JavaScript</option>
                            <option value="Python" <?php echo ($submission['language'] ?? '') == 'Python' ? 'selected' : ''; ?>>Python</option>
                            <option value="Java" <?php echo ($submission['language'] ?? '') == 'Java' ? 'selected' : ''; ?>>Java</option>
                            <option value="C#" <?php echo ($submission['language'] ?? '') == 'C#' ? 'selected' : ''; ?>>C#</option>
                            <option value="C++" <?php echo ($submission['language'] ?? '') == 'C++' ? 'selected' : ''; ?>>C++</option>
                            <option value="Ruby" <?php echo ($submission['language'] ?? '') == 'Ruby' ? 'selected' : ''; ?>>Ruby</option>
                            <option value="Go" <?php echo ($submission['language'] ?? '') == 'Go' ? 'selected' : ''; ?>>Go</option>
                            <option value="Rust" <?php echo ($submission['language'] ?? '') == 'Rust' ? 'selected' : ''; ?>>Rust</option>
                            <option value="TypeScript" <?php echo ($submission['language'] ?? '') == 'TypeScript' ? 'selected' : ''; ?>>TypeScript</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="code" class="form-label">Code source</label>
                        <textarea class="form-control font-monospace" id="code" name="code" rows="15" required><?php echo htmlspecialchars($submission['code'] ?? ''); ?></textarea>
                        <small class="text-muted">Modifiez votre code ici</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="explanation" class="form-label">Explication de votre approche</label>
                        <textarea class="form-control" id="explanation" name="explanation" rows="5" required><?php echo htmlspecialchars($submission['explanation'] ?? ''); ?></textarea>
                        <small class="text-muted">Expliquez comment vous avez résolu le problème</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="github" class="form-label">Lien GitHub (optionnel)</label>
                        <input type="url" class="form-control" id="github" name="github" 
                               value="<?php echo htmlspecialchars($submission['github_repo'] ?? ''); ?>"
                               placeholder="https://github.com/...">
                    </div>
                    
                    <div class="mb-3">
                        <label for="demo" class="form-label">Lien de démo (optionnel)</label>
                        <input type="url" class="form-control" id="demo" name="demo" 
                               value="<?php echo htmlspecialchars($submission['demo_link'] ?? ''); ?>"
                               placeholder="https://...">
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Mettre à jour la solution
                        </button>
                        <a href="<?php echo BASE_URL; ?>/public/index.php?action=submission&id=<?php echo $submission['id']; ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>