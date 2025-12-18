<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/css/styles.css">
    <script src="/node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
    <title>NBO Store - Accueil</title>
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
                            <a class="nav-link" href="/panier">Panier</a>
                        </li>
                        <?php if (isset($_SESSION['login'])): ?>
                            <li class="nav-item" id="adminMenu" style="display: none;">
                                <a class="nav-link" href="/admin/articles">Admin - Éditer</a>
                            </li>
                            <li class="nav-item" id="addMenu" style="display: none;">
                                <a class="nav-link" href="/admin/ajouter">Admin - Ajouter</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/logout">Déconnexion</a>
                            </li>
                        <?php else: ?>
                            <li class="nav-item">
                                <a class="nav-link" href="/login">Admin</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main>
        <div class="container text-center">
            <h2 class="mb-5 mt-5">Nos articles</h2>
            <div class="row">
                <?php foreach ($articles as $article): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="/images/M<?= htmlspecialchars($article['url']) ?>" 
                                 class="card-img-top" 
                                 alt="<?= htmlspecialchars($article['titre']) ?>"
                                 style="cursor: pointer; object-fit: cover; height: 250px;">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($article['titre']) ?></h5>
                                <p class="card-text"><?= htmlspecialchars($article['description']) ?></p>
                                <p class="card-text"><strong><?= htmlspecialchars($article['prix']) ?> €</strong></p>
                                <p class="card-text">
                                    <small class="text-muted"><?= htmlspecialchars($article['qteStocks']) ?> restants</small>
                                </p>
                                <form action="/" method="post" style="display: inline;">
                                    <input type="hidden" name="panier" value="<?= htmlspecialchars($article['id']) ?>">
                                    <button type="submit" class="btn btn-primary">Ajouter au panier</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <!-- Modal pour agrandir les images -->
    <div id="imageModal" class="modal fade" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-body text-center">
                    <img id="modalImage" src="" style="max-width: 100%; max-height: 600px;">
                </div>
            </div>
        </div>
    </div>

    <script>
        // Afficher les menus admin si connecté
        <?php if (isset($_SESSION['login']) && $_SESSION['login'] === 'root'): ?>
            document.getElementById('adminMenu').style.display = 'block';
            document.getElementById('addMenu').style.display = 'block';
        <?php endif; ?>

        // Event listeners pour agrandir les images
        document.querySelectorAll('.card-img-top').forEach(img => {
            img.addEventListener('click', function() {
                document.getElementById('modalImage').src = this.src;
                new bootstrap.Modal(document.getElementById('imageModal')).show();
            });
        });
    </script>
</body>
</html>
