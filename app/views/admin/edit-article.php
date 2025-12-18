<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/css/styles.css">
    <script src="/node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
    <title>Admin - Modifier un article - NBO Store</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="/">NBO Store</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/articles">Retour à la liste</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/logout">Déconnexion</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4">Modifier l'article</h2>

                <form action="/admin/modifier/<?= htmlspecialchars($article['id']) ?>" method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="titre" class="form-label">Titre de l'article *</label>
                        <input type="text" class="form-control" id="titre" name="titre" 
                               value="<?= htmlspecialchars($article['titre']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description *</label>
                        <textarea class="form-control" id="description" name="descriptioion" rows="3" required><?= htmlspecialchars($article['description']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="prix" class="form-label">Prix *</label>
                        <input type="number" class="form-control" id="prix" name="prix" 
                               step="0.01" value="<?= htmlspecialchars($article['prix']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="quantite" class="form-label">Quantité en stock *</label>
                        <input type="number" class="form-control" id="quantite" name="Quantitee" 
                               value="<?= htmlspecialchars($article['qteStocks']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">Nouvelle image (optionnel)</label>
                        <input type="file" class="form-control" id="image" name="image" 
                               accept="image/jpeg,image/png,image/gif,image/webp">
                        <small class="text-muted">Laisser vide pour conserver l'image actuelle</small>
                    </div>

                    <div class="mb-3">
                        <p><strong>Image actuelle :</strong></p>
                        <img src="/images/M<?= htmlspecialchars($article['url']) ?>" 
                             style="max-width: 200px; max-height: 200px; object-fit: cover;">
                    </div>

                    <div class="mb-3 text-muted">
                        <small>* Champs obligatoires</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Modifier l'article</button>
                    <a href="/admin/articles" class="btn btn-secondary w-100 mt-2">Annuler</a>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
