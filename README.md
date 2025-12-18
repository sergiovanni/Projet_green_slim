# NBO Store - Application E-commerce Slim 4

Une boutique en ligne fonctionnelle avec **Slim 4 Framework** permettant de consulter et acheter des articles, gérer le panier et administrer les produits.

## 🚀 Démarrage rapide

### Prérequis

- PHP 7.4+
- MySQL/MariaDB
- Composer (pour les dépendances)

### Installation

1. **Cloner le projet** (si applicable)

```bash
git clone <repository>
cd Slim
```

2. **Installer les dépendances**

```bash
composer install
```

3. **Configurer la base de données**

Créer la table `Articlephp` :

```sql
CREATE TABLE IF NOT EXISTS Articlephp (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255) NOT NULL,
    description TEXT,
    prix DECIMAL(10, 2) NOT NULL,
    url VARCHAR(255),
    qteStocks INT NOT NULL
);
```

4. **Lancer le serveur**

```bash
php -S localhost:8000 -t public
```

5. **Accéder à l'application**

- Accueil : http://localhost:8000/
- Admin : http://localhost:8000/login (Identifiants : root / root)

## 📁 Structure du Projet

```
app/
├── Controllers/          # Logique des routes
│   ├── ArticleController.php    # Catalogue
│   ├── CartController.php       # Gestion du panier
│   ├── AdminController.php      # Admin - articles
│   ├── AuthController.php       # Authentification
│   └── PaymentController.php    # Paiement
├── Models/              # Couche données
│   ├── Article.php
│   ├── User.php
│   └── Cart.php
├── views/               # Templates (PHP natif)
│   ├── home.php
│   ├── login.php
│   ├── cart.php
│   ├── payment.php
│   ├── payment-success.php
│   └── admin/
│       ├── edit-articles.php
│       ├── add-article.php
│       └── edit-article.php
├── route.php            # Définition des routes Slim
└── db.php               # Connexion PDO

public/
├── index.php            # Point d'entrée
├── css/
│   └── styles.css
└── images/              # Images des articles
```

## 🔄 Flux Principal

### Utilisateur Client

1. **Page d'accueil** (`/`) : voir les articles en stock
2. **Ajouter au panier** : clic sur "Ajouter au panier"
3. **Voir le panier** (`/panier`) : vérifier la commande
4. **Paiement** (`/paiement`) : remplir les infos de carte
5. **Confirmation** (`/paiement-success`) : commande complétée

### Administrateur

1. **Login** (`/login`) : authentification avec `root`/`root`
2. **Liste des articles** (`/admin/articles`) : voir tous les produits
3. **Ajouter un article** (`/admin/ajouter`) : créer un nouveau produit
4. **Modifier un article** (`/admin/modifier/{id}`) : éditer les détails
5. **Supprimer un article** (`/admin/supprimer/{id}`) : retirer un produit

## 🔐 Authentification

**Identifiants actuels** (à améliorer en production) :

- Login : `root`
- Mot de passe : `root`

Les identifiants sont vérifiés dans `AuthController::handleLogin()` et stockés en session.

## 🛒 Gestion du Panier

Le panier est géré en session PHP :

```php
$_SESSION['panier'] = [
    1 => 2,  // Article ID 1, quantité 2
    3 => 1   // Article ID 3, quantité 1
]
```

**Modèle `Cart`** avec méthodes statiques :

- `add($articleId)` : ajouter un article
- `remove($articleId)` : retirer/décrémenter
- `getContent()` : récupérer le contenu
- `clear()` : vider le panier

## 💳 Paiement

**Validation côté serveur** :

- Numéro de carte : exactement 16 chiffres
- Date d'expiration : min 3 mois (90 jours)
- Cryptogramme : exactement 3 chiffres

Après succès :

1. Le stock de chaque article est décrementé
2. Le panier est vidé
3. L'utilisateur reçoit une confirmation

## 📸 Gestion des Images

- **Format** : JPG, PNG, GIF, WebP
- **Stockage** : `/public/images/`
- **Miniatures** : créées automatiquement avec préfixe `M` (ex: `Mimage.jpg`)
- **Qualité miniature** : 80% (compression JPEG)

## 🛠️ Architecture Technique

### Contrôleurs

Chaque contrôleur reçoit la connexion `$db` et instancie les modèles :

```php
class ArticleController {
    private $articleModel;

    public function __construct($db) {
        $this->articleModel = new Article($db);
    }
}
```

### Modèles

Encapsulent la logique métier et les requêtes SQL :

```php
class Article {
    public function getAll() { /* ... */ }
    public function create($titre, $description, $prix, $url, $qteStocks) { /* ... */ }
    public function update($id, ...) { /* ... */ }
    public function decreaseStock($id, $quantity) { /* ... */ }
}
```

### Routes Slim

Définies dans `app/route.php` avec namespaces :

```php
$app->get('/', function (Request $req, Response $res) use ($articleCtrl) {
    return $articleCtrl->home($req, $res);
});
```

## 🔒 Sécurité

### Actuellement implémenté

✅ Préparation des requêtes (`$db->prepare()` + `bindParam()`)
✅ Protection admin (vérification de session)

### À améliorer

⚠️ Hash des mots de passe (implémenter `bcrypt` ou `password_hash()`)
⚠️ Protection CSRF (ajouter des tokens)
⚠️ Validation client + serveur robuste
⚠️ Authentification robuste (JWT, OAuth2)
⚠️ Logs et monitoring

## 📝 Tâches Futures

- [ ] Implémenter des vrais utilisateurs (table `users`)
- [ ] Ajouter un système de commandes (historique)
- [ ] Ajouter les catégories de produits
- [ ] Refactoriser les vues en Twig
- [ ] Ajouter la recherche et les filtres
- [ ] Implémenter un vrai système de paiement (Stripe, PayPal)
- [ ] Ajouter des tests unitaires
- [ ] Optimiser les images (WebP, lazy loading)

## 🤝 Contribution

Ce projet a été créé comme exercice d'apprentissage du framework Slim 4.

## 📞 Support

Pour des questions sur l'architecture ou les patterns utilisés, consultez `.github/copilot-instructions.md`.
