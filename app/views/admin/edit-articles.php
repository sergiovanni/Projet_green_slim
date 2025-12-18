<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/css/styles.css">
    <script src="/node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
    <title>Edit Article - NBO Store</title>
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
                            <a class="nav-link" href="/admin/ajouter">Ajouter un Article</a>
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
        <h2 class="mb-4">Edit Article</h2>

        <div class="row">
            <?php foreach ($articles as $article): ?>
                <div class="col-md-4 mb-4">
                    <div class="card">
                        <img src="/images/M<?= htmlspecialchars($article['url']) ?>"
                             class="card-img-top"
                             alt="<?= htmlspecialchars($article['titre']) ?>"
                             style="object-fit: cover; height: 200px;">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($article['titre']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($article['description']) ?></p>
                            <p class="card-text">
                                <strong><?= htmlspecialchars($article['prix']) ?> €</strong>
                            </p>
                            <p class="card-text">
                                <small class="text-muted"><?= htmlspecialchars($article['qteStocks']) ?> en stock</small>
                            </p>

                            <a href="/admin/modifier/<?= htmlspecialchars($article['id']) ?>"
                               class="btn btn-primary btn-sm">Modifier</a>
                            <a href="/admin/supprimer/<?= htmlspecialchars($article['id']) ?>"
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?');">
                                Supprimer
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
</body>
</html>
