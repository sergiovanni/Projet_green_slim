<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/css/styles.css">
    <script src="/node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
    <title>Connexion Admin - NBO Store</title>
</head>
<body>
    <header>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="/">NBO Store</a>
            </div>
        </nav>
    </header>

    <main class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4 text-center">Connexion Admin</h2>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        Identifiants incorrects
                    </div>
                <?php endif; ?>

                <form action="/login" method="post">
                    <div class="mb-3">
                        <label for="login" class="form-label">Login :</label>
                        <input type="text" class="form-control" id="login" name="Login" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe :</label>
                        <input type="password" class="form-control" id="password" name="Mdp" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Valider</button>
                </form>

                <hr>
                <p class="text-muted text-center">Identifiants de test : root / root</p>
                <a href="/" class="btn btn-secondary w-100">Retour à l'accueil</a>
            </div>
        </div>
    </main>

</body>
</html>
