<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="/css/styles.css">
    <script src="/node_modules/bootstrap/dist/js/bootstrap.bundle.js"></script>
    <title>Panier - NBO Store</title>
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
                            <a class="nav-link active" href="/panier">Panier</a>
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
        <?php if ($isEmpty): ?>
            <div class="alert alert-info text-center">
                <h3>Votre panier est vide</h3>
                <a href="/" class="btn btn-primary mt-3">Continuer vos achats</a>
            </div>
        <?php else: ?>
            <h2 class="mb-4">Votre panier</h2>

            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['article']['titre']) ?></td>
                            <td><?= htmlspecialchars($item['article']['description']) ?></td>
                            <td><?= htmlspecialchars($item['article']['prix']) ?> €</td>
                            <td><?= htmlspecialchars($item['quantity']) ?></td>
                            <td><?= htmlspecialchars($item['itemTotal']) ?> €</td>
                            <td>
                                <form action="/panier" method="post" style="display: inline;">
                                    <input type="hidden" name="retire" value="<?= htmlspecialchars($item['article']['id']) ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Retirer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <tr class="table-active">
                        <td colspan="4" class="text-end"><strong>Prix Total :</strong></td>
                        <td><strong><?= htmlspecialchars($total) ?> €</strong></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>

            <div class="mt-4">
                <a href="/" class="btn btn-secondary">Continuer vos achats</a>
                <a href="/paiement" class="btn btn-primary float-end" id="payer">Passer la commande</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
