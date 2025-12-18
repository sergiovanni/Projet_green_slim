# Diagrammes d'Architecture - NBO Store

## 1. Architecture MVC

```
┌─────────────────────────────────────────────────────────────┐
│                    SLIM 4 FRAMEWORK                         │
│                    (Routing + Middleware)                   │
└─────────────────────────────────────────────────────────────┘
                              │
                    ┌─────────┴─────────┐
                    │                   │
        ┌───────────▼──────────┐   ┌───▼────────────────┐
        │   CONTROLLERS        │   │   REQUEST FLOW     │
        │                      │   │                    │
        │ • Article            │   │ HTTP Request       │
        │ • Admin              │   │    ↓               │
        │ • Cart               │   │ Router (route.php) │
        │ • Auth               │   │    ↓               │
        │ • Payment            │   │ Controller         │
        └───────────┬──────────┘   │    ↓               │
                    │              │ Model Access       │
                    │              │    ↓               │
        ┌───────────▼──────────┐   │ Database Query     │
        │      MODELS          │   │    ↓               │
        │                      │   │ View Render        │
        │ • Article (CRUD)     │   │    ↓               │
        │ • User (Auth)        │   │ HTTP Response      │
        │ • Cart (Session)     │   │                    │
        └───────────┬──────────┘   └────────────────────┘
                    │
        ┌───────────▼──────────┐
        │    DATABASE (PDO)    │
        │                      │
        │ Articlephp Table     │
        │ (id, titre, prix...) │
        └──────────────────────┘

        ┌──────────────────────┐
        │       VIEWS          │
        │                      │
        │ • home.php           │
        │ • cart.php           │
        │ • payment.php        │
        │ • admin/*.php        │
        └──────────────────────┘
```

## 2. Flux Utilisateur Client

```
START
  │
  ├─→ [GET /] ───────────────────→ ArticleController::home()
  │                                  ↓
  │                           Article::getAllInStock()
  │                                  ↓
  │                           Rendu home.php (8 templates)
  │
  ├─→ [POST /] Add to Cart ──────→ CartController::add()
  │                                  ↓
  │                           Cart::add($articleId)
  │                                  ↓
  │                           $_SESSION['panier'][$id] += qty
  │
  ├─→ [GET /panier] ─────────────→ CartController::show()
  │                                  ↓
  │                           Récupère le panier
  │                           Calcule le total
  │                                  ↓
  │                           Rendu cart.php
  │
  ├─→ [POST /panier] Remove ─────→ CartController::remove()
  │                                  ↓
  │                           Cart::remove($articleId)
  │                           Décrémente ou supprime
  │
  ├─→ [GET /paiement] ───────────→ PaymentController::show()
  │                                  ↓
  │                           Rendu payment.php (form)
  │
  ├─→ [POST /paiement] ──────────→ PaymentController::process()
  │                                  │
  │                                  ├─ Valider carte (16 digits)
  │                                  ├─ Valider exp (3+ mois)
  │                                  ├─ Valider CVV (3 digits)
  │                                  │
  │                                  └─ Si OK:
  │                                       │
  │                                       ├─ Foreach article:
  │                                       │    Article::decreaseStock()
  │                                       │
  │                                       ├─ Cart::clear()
  │                                       │
  │                                       └─ Redirect /paiement-success
  │                                  │
  │                                  └─ Si KO:
  │                                       Redirect /paiement?error=1
  │
  └─→ [GET /paiement-success] ───→ PaymentController::success()
                                       ↓
                                   Rendu payment-success.php
                                       │
                                     END
```

## 3. Flux Administrateur

```
START
  │
  ├─→ [GET /login] ──────────────→ AuthController::showLogin()
  │                                  ↓
  │                           Rendu login.php
  │
  ├─→ [POST /login] ─────────────→ AuthController::handleLogin()
  │                                  │
  │                                  ├─ Si Login=root && Mdp=root
  │                                  │    │
  │                                  │    ├─ $_SESSION['login'] = 'root'
  │                                  │    ├─ $_SESSION['Mdp'] = 'root'
  │                                  │    │
  │                                  │    └─ Redirect /
  │                                  │
  │                                  └─ Si erreur
  │                                       Redirect /login?error=1
  │
  ├─→ [GET /admin/articles] ─────→ AdminController::editArticles()
  │                                  │
  │                                  ├─ checkAdmin() ✓
  │                                  │
  │                                  ├─ Article::getAll()
  │                                  │
  │                                  └─ Rendu edit-articles.php
  │
  ├─→ [GET /admin/ajouter] ──────→ AdminController::showAdd()
  │                                  │
  │                                  ├─ checkAdmin() ✓
  │                                  │
  │                                  └─ Rendu add-article.php
  │
  ├─→ [POST /admin/ajouter] ─────→ AdminController::handleAdd()
  │                                  │
  │                                  ├─ checkAdmin() ✓
  │                                  │
  │                                  ├─ uploadImage()
  │                                  │    ├─ Déplacer le fichier
  │                                  │    ├─ Valider le type
  │                                  │    └─ Créer miniature
  │                                  │
  │                                  ├─ Article::create()
  │                                  │
  │                                  └─ Redirect /admin/articles
  │
  ├─→ [GET /admin/modifier/{id}] ─→ AdminController::showEdit()
  │                                  │
  │                                  ├─ checkAdmin() ✓
  │                                  │
  │                                  ├─ Article::getById($id)
  │                                  │
  │                                  └─ Rendu edit-article.php
  │
  ├─→ [POST /admin/modifier/{id}]→ AdminController::handleEdit()
  │                                  │
  │                                  ├─ checkAdmin() ✓
  │                                  │
  │                                  ├─ Si image fournie:
  │                                  │    uploadImage()
  │                                  │
  │                                  ├─ Article::update()
  │                                  │
  │                                  └─ Redirect /admin/articles
  │
  ├─→ [GET /admin/supprimer/{id}] → AdminController::delete()
  │                                  │
  │                                  ├─ checkAdmin() ✓
  │                                  │
  │                                  ├─ Article::delete($id)
  │                                  │
  │                                  └─ Redirect /admin/articles
  │
  └─→ [GET /logout] ─────────────→ AuthController::logout()
                                       │
                                       ├─ session_destroy()
                                       │
                                       └─ Redirect /
```

## 4. Session & Panier

```
┌──────────────────────────────────┐
│     $_SESSION (PHP Native)       │
├──────────────────────────────────┤
│                                  │
│ $_SESSION['login'] = 'root'      │ (après login)
│ $_SESSION['Mdp'] = 'root'        │ (après login)
│ $_SESSION['role'] = 'admin'      │ (après login)
│                                  │
│ $_SESSION['panier'] = [          │ (structure panier)
│     1 => 2,          ← Article ID 1, qty 2
│     3 => 1,          ← Article ID 3, qty 1
│     5 => 3           ← Article ID 5, qty 3
│ ]                                │
│                                  │
└──────────────────────────────────┘

Opérations Panier:
  Cart::add(1)          → $_SESSION['panier'][1] = 1
  Cart::add(1)          → $_SESSION['panier'][1] = 2
  Cart::remove(1)       → $_SESSION['panier'][1] = 1
  Cart::remove(1)       → unset($_SESSION['panier'][1])
  Cart::clear()         → $_SESSION['panier'] = []
```

## 5. Structure BD

```
┌──────────────────────────────────────────────────────────┐
│              Table: Articlephp                           │
├────┬──────────┬──────────────┬────────┬─────┬───────────┤
│ id │  titre   │ description  │  prix  │ url │ qteStocks │
├────┼──────────┼──────────────┼────────┼─────┼───────────┤
│ 1  │ Maillot  │ Description  │ 79.99  │ ... │    50     │
│    │ France   │              │        │     │           │
├────┼──────────┼──────────────┼────────┼─────┼───────────┤
│ 2  │ Maillot  │ Description  │ 84.99  │ ... │    35     │
│    │ Espagne  │              │        │     │           │
└────┴──────────┴──────────────┴────────┴─────┴───────────┘

PDO Requêtes:
  getAll()           → SELECT * FROM Articlephp
  getAllInStock()    → SELECT * WHERE qteStocks > 0
  getById($id)       → SELECT * WHERE id = ?
  create(...)        → INSERT INTO ...
  update(...)        → UPDATE ... SET ...
  delete($id)        → DELETE FROM ... WHERE id = ?
  decreaseStock(...) → UPDATE SET qteStocks = qteStocks - ?
```

## 6. Upload d'Image

```
┌─────────────────────────────────────────────┐
│         Processus d'Upload                  │
└─────────────────────────────────────────────┘

[User selects image]
        │
        ↓
[POST /admin/ajouter (multipart/form-data)]
        │
        ↓
AdminController::handleAdd()
        │
        ↓
uploadImage($uploadedFile)
        │
        ├─→ Valider type (jpg, png, gif, webp)
        │
        ├─→ Valider taille (< 2MB)
        │
        ├─→ Déplacer vers /public/images/original.jpg
        │
        ├─→ createThumbnail()
        │   │
        │   ├─ imagecreatefrom*($source)
        │   ├─ imagejpeg($image, Moriginal.jpg, 80)
        │   └─ imagedestroy($image)
        │
        ├─→ Retourner le filename
        │
        └─→ Article::create($titre, $desc, $prix, filename, $qty)

Résultat:
  /public/images/original.jpg       ← image originale
  /public/images/Moriginal.jpg      ← miniature (80% qualité)
```

## 7. Validation Paiement

```
[Utilisateur remplit le formulaire]
        │
        ↓
┌──────────────────────────┐
│ numéro de carte: 1234... │
│ date: 2026-06-15         │
│ CVV: 123                 │
└──────────────────────────┘
        │
        ↓
[POST /paiement]
        │
        ↓
PaymentController::process()
        │
        ├─→ Validation 1: Longueur carte
        │   └─ strlen($card) === 16 ✓
        │
        ├─→ Validation 2: Tous les chiffres
        │   └─ ctype_digit($card) ✓
        │
        ├─→ Validation 3: Longueur CVV
        │   └─ strlen($cvv) === 3 ✓
        │
        ├─→ Validation 4: Date expiration
        │   │
        │   ├─ strtotime($date) ≥ now + 90 jours ✓
        │   │
        │   └─ Si OK: Traiter le paiement
        │       │
        │       ├─ Foreach article in panier:
        │       │    decreaseStock(articleId, qty)
        │       │
        │       ├─ Cart::clear()
        │       │
        │       └─ Redirect /paiement-success
        │
        └─→ Si erreur: Redirect /paiement?error=1
```

## 8. Dépendances

```
┌──────────────────────────────────────────────────┐
│         Slim 4 Application                      │
└──────────────────────────────────────────────────┘
            │
            ├─→ slim/slim ^4.*
            │   └─ Framework HTTP routing
            │
            ├─→ slim/psr7 ^1.8
            │   └─ PSR-7 HTTP message factory
            │
            ├─→ nyholm/psr7 ^1.8
            │   └─ PSR-7 HTTP message implementation
            │
            ├─→ nyholm/psr7-server ^1.1
            │   └─ PSR-7 Server Request factory
            │
            ├─→ vlucas/phpdotenv ^5.6
            │   └─ .env configuration loading
            │
            └─→ PHP Native
                ├─ PDO (Database)
                ├─ Sessions
                ├─ GD Library (Image manipulation)
                └─ Standard Library
```

---

**Diagrammes créés pour la documentation - Décembre 2025**
