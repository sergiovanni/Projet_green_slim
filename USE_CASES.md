# Cas d'Usage et Exemples

Guide pratique pour utiliser et étendre l'application NBO Store.

## 🛍️ Cas d'usage client

### 1. Consulter les articles en stock

**URL** : `GET /`

L'utilisateur voit tous les articles avec `qteStocks > 0`.

**Contrôleur** : `ArticleController::home()`
**Modèle** : `Article::getAllInStock()`

### 2. Ajouter un article au panier

**URL** : `POST /`
**Données** :

```html
<form action="/" method="post">
  <input type="hidden" name="panier" value="1" />
  <button type="submit">Ajouter au panier</button>
</form>
```

**Résultat** : L'article est ajouté à `$_SESSION['panier']`

### 3. Consulter le panier

**URL** : `GET /panier`

Le panier affiche le total avec tous les articles.

**Contrôleur** : `CartController::show()`

### 4. Retirer un article du panier

**URL** : `POST /panier`
**Données** :

```html
<form action="/panier" method="post">
  <input type="hidden" name="retire" value="1" />
  <button type="submit">Retirer</button>
</form>
```

### 5. Passer commande

1. Accès `/paiement`
2. Remplir le formulaire :
   - Numéro carte : 16 chiffres (ex: 1234567890123456)
   - Date expiration : >= 3 mois (ex: 2026-06-15)
   - CVV : 3 chiffres (ex: 123)
3. Soumettre : `POST /paiement`
4. Confirmation : `/paiement-success`

**Résultat** : Le stock diminue et le panier se vide

---

## 👨‍💼 Cas d'usage admin

### 1. Se connecter

**URL** : `GET /login`

**POST** :

```html
<form action="/login" method="post">
  <input name="Login" value="root" />
  <input name="Mdp" type="password" value="root" />
  <button type="submit">Valider</button>
</form>
```

**Session créée** :

- `$_SESSION['login'] = 'root'`
- `$_SESSION['Mdp'] = 'root'`
- `$_SESSION['role'] = 'admin'`

### 2. Voir la liste des articles

**URL** : `GET /admin/articles`

**Protection** : `AdminController::checkAdmin()`

Affiche tous les articles avec boutons Modifier/Supprimer.

### 3. Ajouter un article

**GET** `/admin/ajouter` : Affiche le formulaire

**POST** `/admin/ajouter` : Ajoute l'article

```html
<form action="/admin/ajouter" method="post" enctype="multipart/form-data">
  <input name="titre" value="Maillot France" />
  <textarea name="descriptioion">Description du produit</textarea>
  <input name="prix" type="number" step="0.01" value="49.99" />
  <input name="quantitee" type="number" value="100" />
  <input name="image" type="file" />
  <button type="submit">Ajouter</button>
</form>
```

**Processus** :

1. Upload de l'image dans `/public/images/`
2. Création d'une miniature `Mimage.jpg`
3. Insertion en BD

### 4. Modifier un article

**GET** `/admin/modifier/{id}` : Affiche le formulaire pré-rempli

**POST** `/admin/modifier/{id}` : Met à jour

L'image est optionnelle. Si fournie, elle remplace l'ancienne.

### 5. Supprimer un article

**GET** `/admin/supprimer/{id}` : Supprime l'article

**Confirmation JS** :

```js
onclick = "return confirm('Êtes-vous sûr...')";
```

---

## 💻 Cas d'usage développeur

### Ajouter une nouvelle route

Dans `app/route.php` :

```php
$app->get('/ma-route', function (Request $req, Response $res) {
    // Retourner une réponse
    return $res->getBody()->write('Bonjour');
});
```

### Créer un nouveau contrôleur

```php
namespace App\Controllers;

class MonController {
    private $articleModel;

    public function __construct($db) {
        $this->articleModel = new Article($db);
    }

    public function maMethode(Request $req, Response $res) {
        // Logique...
        return $res;
    }
}
```

### Utiliser le modèle Article

```php
$articles = $this->articleModel->getAllInStock();
$article = $this->articleModel->getById(1);

$this->articleModel->create(
    'Titre',
    'Description',
    99.99,
    'image.jpg',
    50
);

$this->articleModel->decreaseStock(1, 2);
```

### Gérer le panier

```php
use App\Models\Cart;

// Ajouter
Cart::add(1);
Cart::add(2, 3); // quantité 3

// Retirer
Cart::remove(1);

// Récupérer
$content = Cart::getContent(); // ['1' => 2, '2' => 3]

// Vider
Cart::clear();

// Compter
$count = Cart::count(); // 2
```

### Upload d'image

Dans le contrôleur :

```php
private function uploadImage(UploadedFileInterface $uploadedFile) {
    $filename = basename($uploadedFile->getClientFilename());
    $fileType = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    if (!in_array($fileType, $allowedTypes)) {
        return null;
    }

    $targetDir = __DIR__ . '/../../public/images/';
    $targetFile = $targetDir . $filename;

    $uploadedFile->moveTo($targetFile);
    $this->createThumbnail($targetFile, $fileType);

    return $filename;
}
```

### Afficher une vue

```php
ob_start();
extract([
    'articles' => $articles,
    'total' => 100,
]);
include __DIR__ . "/../views/ma-vue.php";
$res->getBody()->write(ob_get_clean());
return $res;
```

### Valider des données

```php
$data = $req->getParsedBody();

if (empty($data['titre']) || strlen($data['titre']) < 3) {
    return $res->withStatus(400);
}

if (!is_numeric($data['prix']) || $data['prix'] <= 0) {
    return $res->withStatus(400);
}
```

### Rediriger

```php
return $res->withHeader('Location', '/admin/articles')->withStatus(302);
```

---

## 🗄️ Exemples BD

### Insérer un article

```sql
INSERT INTO Articlephp (titre, description, prix, url, qteStocks)
VALUES ('Maillot France', 'Maillot de foot blanc', 79.99, 'maillot.jpg', 100);
```

### Récupérer les articles en stock

```sql
SELECT * FROM Articlephp WHERE qteStocks > 0 ORDER BY titre;
```

### Diminuer le stock

```sql
UPDATE Articlephp SET qteStocks = qteStocks - 2 WHERE id = 1;
```

### Supprimer un article

```sql
DELETE FROM Articlephp WHERE id = 5;
```

---

## 🔐 Sécurité - Points à vérifier

✅ **Actuellement sécurisé** :

- Requêtes préparées (PDO prepare)
- Protection des routes admin

❌ **À ajouter** :

- Hash des mots de passe : `password_hash()` / `password_verify()`
- CSRF tokens : `generateToken()` et validation
- Validation client robuste (regex, min/max)
- Rate limiting sur login
- Logging des actions admin
- HTTPS en production

---

## 🎨 Personnaliser le design

### Changer les couleurs Bootstrap

Dans `/public/css/styles.css` :

```css
:root {
  --primary-color: #0d6efd;
  --danger-color: #dc3545;
}
```

### Ajouter des classes personnalisées

```html
<div class="card custom-card">
  <!-- Contenu -->
</div>
```

```css
.custom-card {
  border-radius: 10px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
```

---

## 📊 Déboguer l'application

### Afficher les erreurs

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

### Logger une variable

```php
echo '<pre>' . print_r($data, true) . '</pre>';
var_dump($_SESSION);
```

### Tester une requête SQL

```php
$stmt = db()->query("SELECT * FROM Articlephp LIMIT 1");
var_dump($stmt->fetch(PDO::FETCH_ASSOC));
```

### Vérifier la session

```php
echo '<pre>' . print_r($_SESSION, true) . '</pre>';
```

---

## 📦 Dépendances

- **Slim 4** : Framework web (routing, middleware)
- **Nyholm/PSR7** : Implémentation PSR-7 (requêtes/réponses)
- **PHPDotenv** : Gestion des variables `.env`

Pour ajouter une dépendance :

```bash
composer require vendor/package
composer dump-autoload
```

---

Besoin de plus d'exemples ? Consultez les fichiers des contrôleurs et modèles ! 🚀
