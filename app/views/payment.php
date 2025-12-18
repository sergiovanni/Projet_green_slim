<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/css/styles.css">
    <script src="/node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
    <title>Paiement - NBO Store</title>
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
                        <li class="nav-item">
                            <a class="nav-link" href="/login">Admin</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <h2 class="mb-4 text-center">Formulaire de Paiement</h2>

                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger">
                        Les informations saisies ne sont pas valides. Veuillez réessayer.
                    </div>
                <?php endif; ?>

                <form action="/paiement" method="post">
                    <div class="mb-3">
                        <label for="numcatre" class="form-label">Numéro de carte :</label>
                        <input type="text" class="form-control" id="numcatre" name="numcatre" 
                               placeholder="1234 5678 9012 3456" maxlength="16" required>
                        <small class="text-muted">16 chiffres</small>
                    </div>

                    <div class="mb-3">
                        <label for="dateexpeiration" class="form-label">Date d'expiration :</label>
                        <input type="date" class="form-control" id="dateexpeiration" name="dateexpeiration" required>
                        <small class="text-muted">Minimum 3 mois à partir d'aujourd'hui</small>
                    </div>

                    <div class="mb-3">
                        <label for="numCrypto" class="form-label">Cryptogramme :</label>
                        <input type="text" class="form-control" id="numCrypto" name="numCrypto" 
                               placeholder="123" maxlength="3" required>
                        <small class="text-muted">3 chiffres au verso de votre carte</small>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Valider le paiement</button>
                </form>

                <a href="/panier" class="btn btn-secondary w-100 mt-2">Retour au panier</a>
            </div>
        </div>
    </main>
</body>
</html>
