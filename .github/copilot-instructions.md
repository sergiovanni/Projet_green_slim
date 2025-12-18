# NBO Store - Instructions pour Copilot

Une application e-commerce complète construite avec **Slim 4**, permettant de consulter/acheter des articles, gérer le panier et un système d'administration.

## Architecture Générale

### Structure MVC Simplifiée

```
app/
├── Controllers/      # Logique des routes (ArticleController, AdminController, etc.)
├── Models/          # Couche données (Article, User, Cart)
├── views/           # Templates PHP/HTML (pas Twig, PHP natif)
├── Traits/          # Classes utilitaires réutilisables
├── route.php        # Définition de toutes les routes Slim
└── db.php           # Connexion PDO à MySQL
```

### Stack Technologique

- **Framework** : Slim 4 (micro-framework PHP)
- **Base de données** : MySQL (table `Articlephp`)
- **Templating** : PHP natif (pas Twig)
- **CSS** : Bootstrap 5
- **Session** : PHP native (`$_SESSION`)

## Fonctionnalités Principales

### 1. **Catalogue Public** (`/`)

- Affiche tous les articles en stock (`qteStocks > 0`)
- Bouton "Ajouter au panier" pour chaque article
- Modale pour agrandir les images
- **Contrôleur** : `ArticleController::home()`

### 2. **Gestion du Panier** (`/panier`)

- Affiche les articles du panier avec calcul du total
- Boutons pour retirer des articles (décrémente quantité)
- Lien vers le paiement
- **Modèle** : `Cart` (gère `$_SESSION['panier']` avec structure `[articleId => quantity]`)
- **Contrôleur** : `CartController::show()`, `CartController::remove()`

### 3. **Paiement** (`/paiement` → `/paiement-success`)

- Formulaire : numéro carte (16 chiffres), date expiration (min 3 mois), CVV (3 chiffres)
- Validation des champs côté serveur
- **Après succès** : diminue le stock de chaque article et vide le panier
- **Contrôleur** : `PaymentController::process()`

### 4. **Authentification Admin** (`/login`)

- Identifiants simples : `root` / `root`
- Crée `$_SESSION['login']` et `$_SESSION['Mdp']`
- **Contrôleur** : `AuthController::handleLogin()`

### 5. **Admin - Gestion Articles**

- **Lister** (`/admin/articles`) : liste avec boutons Modifier/Supprimer
- **Ajouter** (`/admin/ajouter`) : formulaire + upload image
- **Modifier** (`/admin/modifier/{id}`) : pré-remplissage + image optionnelle
- **Supprimer** (`/admin/supprimer/{id}`) : confirmation avant suppression
- **Contrôleur** : `AdminController` avec protection `checkAdmin()`

## Patterns et Conventions

### Contrôleurs

Chaque contrôleur reçoit `$db` au constructeur et instancie les modèles nécessaires :

```php
public function __construct($db) {
    $this->articleModel = new Article($db);
}
```

**Méthodes de route standard** :

- `show()` ou `showXxx()` : affiche un formulaire/page
- `handleXxx()` ou `process()` : traite un POST
- Les vues sont rendues via `ob_start()` / `include` / `ob_get_clean()`

### Modèles

- **Article** : méthodes CRUD + `getByID()`, `getAll()`, `getAllInStock()`, `decreaseStock()`
- **User** : `authenticate()` pour login simple
- **Cart** : méthodes statiques pour panier en session (`add()`, `remove()`, `getContent()`, `clear()`)

### Vues PHP Natives

- Pas de moteur de templating, PHP natif avec `extract()` pour variables
- Images stockées dans `/public/images/` (format original et miniature `M{filename}`)
- Bootstrap 5 pour le styling

### Gestion de la Session

- `$_SESSION['login']` : identifiant admin
- `$_SESSION['Mdp']` : mot de passe admin (mauvaise pratique, à améliorer)
- `$_SESSION['panier']` : array associatif `[articleId => quantity]`

## Base de Données

### Table `Articlephp`

```sql
CREATE TABLE Articlephp (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(255),
    description TEXT,
    prix DECIMAL(10, 2),
    url VARCHAR(255),           -- nom du fichier image
    qteStocks INT
);
```

## Flux de Requête Typique

1. **Requête HTTP** → `/admin/ajouter` (GET)
2. **Route Slim** → `$app->get('/admin/ajouter', ...)`
3. **Contrôleur** → `AdminController::showAdd()`
4. **Vue** → inclut `app/views/admin/add-article.php` via `ob_*`
5. **HTML + Bootstrap** → rendu avec données

Pour un POST (formulaire) :

1. Routage vers `handleAdd()`
2. Récupération données : `$data = $req->getParsedBody()`, `$uploadedFiles = $req->getUploadedFiles()`
3. Upload image : `$this->uploadImage()` → déplace dans `/public/images/`
4. Modèle : `$this->articleModel->create(...)`
5. Redirection : `$res->withHeader('Location', ...)->withStatus(302)`

## Points Clés pour l'IA

### À Respecter

- **Toutes les routes** doivent passer par les Contrôleurs
- **Les modèles** contiennent la logique métier (requêtes SQL)
- **Les vues** ne contiennent pas de logique complexe
- **Protection admin** : vérifier `$_SESSION['login'] === 'root'` avant actions sensibles
- **Images** : créer miniature JPG avec `imagejpeg()` et préfixe `M`

### Pour Ajouter une Fonctionnalité

1. Créer/mettre à jour un Contrôleur
2. Créer les routes dans `app/route.php`
3. Ajouter les méthodes au Modèle si besoin
4. Créer les vues PHP
5. Tester en appelant les URLs

### Considérations de Sécurité (à améliorer)

- Pas d'authentification robuste (credentials en dur)
- Pas de hash de mot de passe
- Pas de CSRF protection
- Pas de validation forte côté client (à ajouter)
- SQL injection : utiliser `$db->prepare()` systématiquement (déjà fait)

## Commandes Utiles

```bash
# Lancer le serveur local Slim
php -S localhost:8000 -t public

# Vérifier la base de données
# Connexion : host=lakartxela.iutbayonne.univ-pau.fr
#            user=strouilh_bd, pass=strouilh_bd
#            db=strouilh_bd
```

## Extension Future

- Implémenter les images avec Twig et theme responsif
- Ajouter authentification robuste (bcrypt, JWT)
- Refactoriser vues en Twig templates
- Ajouter validation Zend-Validator
- Implémenter un vrai système de paiement (Stripe, PayPal)
