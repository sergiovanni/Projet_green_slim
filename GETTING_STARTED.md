# Guide de Démarrage - NBO Store

## ✅ Installation Complète

Toute l'application a été mise en place ! Voici les prochaines étapes.

## 🚀 Démarrage rapide

### Option 1 : Depuis Windows

```bash
# Double-cliquer sur le fichier ou exécuter :
start-server.bat
```

### Option 2 : Depuis n'importe quel système

```bash
php -S localhost:8000 -t public
```

### Option 3 : Utiliser le terminal intégré VS Code

```bash
# Terminaux > Nouveau terminal intégrés
php -S localhost:8000 -t public
```

## 🌐 Accéder à l'application

Une fois le serveur lancé :

1. **Catalogue (public)** : http://localhost:8000/
2. **Panier** : http://localhost:8000/panier
3. **Admin - Login** : http://localhost:8000/login
   - Username : `root`
   - Password : `root`
4. **Test BD** : http://localhost:8000/test-db.php

## 🎯 Vérifier que tout fonctionne

```bash
# Exécuter le test complet
php test-routes.php
```

Tous les tests doivent être ✅ avant de démarrer.

## 📊 Flux de l'application

### Client

```
Accueil (/)
  ↓
Voir articles
  ↓
Ajouter au panier (POST /)
  ↓
Voir panier (/panier)
  ↓
Retirer un article (POST /panier)
  ↓
Aller au paiement (/paiement)
  ↓
Remplir le formulaire (POST /paiement)
  ↓
Confirmation (/paiement-success)
```

### Admin

```
Login (/login)
  ↓
Valider identifiants (POST /login)
  ↓
Liste des articles (/admin/articles)
  ↓
Ajouter (/admin/ajouter)
  ├─ Voir formulaire (GET /admin/ajouter)
  └─ Soumettre (POST /admin/ajouter)
  ↓
Modifier (/admin/modifier/{id})
  ├─ Voir formulaire (GET /admin/modifier/{id})
  └─ Soumettre (POST /admin/modifier/{id})
  ↓
Supprimer (/admin/supprimer/{id})
```

## 📁 Structure finale

```
app/
├── Controllers/
│   ├── ArticleController.php      ✅
│   ├── AdminController.php        ✅
│   ├── AuthController.php         ✅
│   ├── CartController.php         ✅
│   └── PaymentController.php      ✅
├── Models/
│   ├── Article.php                ✅
│   ├── User.php                   ✅
│   └── Cart.php                   ✅
├── Traits/
│   ├── ImageHandler.php           ✅
│   └── Validator.php              ✅
├── views/
│   ├── home.php                   ✅
│   ├── login.php                  ✅
│   ├── cart.php                   ✅
│   ├── payment.php                ✅
│   ├── payment-success.php        ✅
│   └── admin/
│       ├── add-article.php        ✅
│       ├── edit-article.php       ✅
│       └── edit-articles.php      ✅
├── route.php                      ✅
└── db.php                         ✅

public/
├── index.php                      ✅
├── test-db.php                    ✅
├── css/styles.css                 ✅
└── images/                        ✅

.github/
└── copilot-instructions.md        ✅

start-server.bat                   ✅
start-server.sh                    ✅
test-routes.php                    ✅
README.md                          ✅
.env                               ✅
.env.example                       ✅
composer.json                      ✅ (MAJ)
```

## 🐛 Dépannage

### Erreur 404 - Route non trouvée

- Vérifiez que le serveur est lancé : http://localhost:8000/
- Vérifiez les routes dans `app/route.php`
- Vérifiez que vous utilisiez la bonne URL

### Erreur de connexion BD

- Vérifiez le fichier `.env` avec les bon identifiants
- Exécutez `php public/test-db.php` pour tester la connexion
- Vérifiez que la table `Articlephp` existe

### Classes non trouvées

- Exécutez `composer dump-autoload` pour régénérer l'autoloader

### Images non affichées

- Vérifiez que le dossier `/public/images/` existe
- Vérifiez les permissions de lecture/écriture

## 📝 Prochaines améliorations

- [ ] Ajouter une vraie authentification (JWT, bcrypt)
- [ ] Ajouter des tests unitaires (PHPUnit)
- [ ] Implémenter des vraies catégories
- [ ] Ajouter recherche et filtres
- [ ] Ajouter un historique de commandes
- [ ] Intégrer un vrai processeur de paiement (Stripe)
- [ ] Optimiser les images (WebP, lazy loading)
- [ ] Ajouter HTTPS en production

## ✨ Architectures respectées

- ✅ Slim 4 Framework pour le routage
- ✅ Architecture MVC (Models, Views, Controllers)
- ✅ Namespaces et PSR-4 Autoloading
- ✅ Séparation des responsabilités
- ✅ PDO avec requêtes préparées (sécurité)
- ✅ Session PHP native
- ✅ Bootstrap 5 pour le design
- ✅ PHP natif pour les templates (pas Twig)

## 🤝 Support

Pour des questions :

1. Consultez `.github/copilot-instructions.md` pour les patterns
2. Consultez `README.md` pour la documentation générale
3. Consultez `composer.json` pour les dépendances

---

**Prêt ?** Lancez le serveur et profitez de votre boutique ! 🎉
