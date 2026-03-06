<?php require_once '../app/views/layouts/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0"><i class="fas fa-code"></i> Soumettre une solution</h4>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label for="language" class="form-label">Langage de programmation</label>
                        <select class="form-select" id="language" name="language" required>
                            <option value="">Choisir un langage</option>
                            <option value="PHP">PHP</option>
                            <option value="JavaScript">JavaScript</option>
                            <option value="Python">Python</option>
                            <option value="Java">Java</option>
                            <option value="C#">C#</option>
                            <option value="C++">C++</option>
                            <option value="Ruby">Ruby</option>
                            <option value="Go">Go</option>
                            <option value="Rust">Rust</option>
                            <option value="TypeScript">TypeScript</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="code" class="form-label">Code source</label>
                        <textarea class="form-control font-monospace" id="code" name="code" rows="15" required></textarea>
                        <small class="text-muted">Collez votre code ici</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="explanation" class="form-label">Explication de votre approche</label>
                        <textarea class="form-control" id="explanation" name="explanation" rows="3" required></textarea>
                        <small class="text-muted">Expliquez comment vous avez résolu le problème</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="github" class="form-label">Lien GitHub (optionnel)</label>
                        <input type="url" class="form-control" id="github" name="github" placeholder="https://github.com/...">
                    </div>
                    
                    <div class="mb-3">
                        <label for="demo" class="form-label">Lien de démo (optionnel)</label>
                        <input type="url" class="form-control" id="demo" name="demo" placeholder="https://...">
                    </div>
                    
                    <hr>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-paper-plane"></i> Soumettre la solution
                        </button>
                        <a href="/public/index.php?action=challenge&id=<?php echo $_GET['challenge_id']; ?>" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once '../app/views/layouts/footer.php'; ?>
