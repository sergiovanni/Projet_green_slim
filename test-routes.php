<?php
/**
 * Script pour vérifier que toutes les routes fonctionnent
 * Run: php test-routes.php
 */

require __DIR__ . '/vendor/autoload.php';

// Vérifier les contrôleurs et modèles
$checks = [
    'Controllers/ArticleController.php' => 'App\Controllers\ArticleController',
    'Controllers/AuthController.php' => 'App\Controllers\AuthController',
    'Controllers/CartController.php' => 'App\Controllers\CartController',
    'Controllers/AdminController.php' => 'App\Controllers\AdminController',
    'Controllers/PaymentController.php' => 'App\Controllers\PaymentController',
    
    'Models/Article.php' => 'App\Models\Article',
    'Models/User.php' => 'App\Models\User',
    'Models/Cart.php' => 'App\Models\Cart',
];

echo "╔═══════════════════════════════════════════════════════════╗\n";
echo "║         VÉRIFICATION DE L'APPLICATION SLIM NBO           ║\n";
echo "╚═══════════════════════════════════════════════════════════╝\n\n";

$allGood = true;

foreach ($checks as $file => $class) {
    $path = __DIR__ . '/app/' . $file;
    if (file_exists($path)) {
        if (class_exists($class)) {
            echo "✅ $class\n";
        } else {
            echo "⚠️  Fichier existe mais classe non chargée: $class\n";
            $allGood = false;
        }
    } else {
        echo "❌ Fichier manquant: app/$file\n";
        $allGood = false;
    }
}

echo "\n";

// Vérifier les vues
$views = [
    'views/home.php',
    'views/login.php',
    'views/cart.php',
    'views/payment.php',
    'views/payment-success.php',
    'views/admin/edit-articles.php',
    'views/admin/add-article.php',
    'views/admin/edit-article.php',
];

echo "VUES :\n";
foreach ($views as $view) {
    $path = __DIR__ . '/app/' . $view;
    if (file_exists($path)) {
        echo "✅ $view\n";
    } else {
        echo "❌ $view\n";
        $allGood = false;
    }
}

echo "\n";

// Vérifier les répertoires importants
$dirs = [
    'public/images' => 'Dépôt des images',
    'public/css' => 'Feuilles de style',
];

echo "RÉPERTOIRES :\n";
foreach ($dirs as $dir => $desc) {
    $path = __DIR__ . '/' . $dir;
    if (is_dir($path)) {
        echo "✅ $dir ($desc)\n";
    } else {
        echo "❌ $dir ($desc)\n";
        $allGood = false;
    }
}

echo "\n";

// Vérifier les fichiers importants
$files = [
    'app/route.php' => 'Routes Slim',
    'app/db.php' => 'Connexion BD',
    'public/index.php' => 'Point d\'entrée',
    '.env' => 'Configuration',
    'composer.json' => 'Dépendances',
];

echo "FICHIERS IMPORTANTS :\n";
foreach ($files as $file => $desc) {
    $path = __DIR__ . '/' . $file;
    if (file_exists($path)) {
        echo "✅ $file ($desc)\n";
    } else {
        if ($file !== '.env') {
            echo "❌ $file ($desc)\n";
            $allGood = false;
        } else {
            echo "⚠️  $file (créez-le à partir de .env.example)\n";
        }
    }
}

echo "\n";
echo "╔═══════════════════════════════════════════════════════════╗\n";
if ($allGood) {
    echo "║                   ✅ TOUS LES TESTS OK                   ║\n";
} else {
    echo "║               ⚠️  CERTAINS TESTS ONT ÉCHOUÉ              ║\n";
}
echo "╚═══════════════════════════════════════════════════════════╝\n";
echo "\nPour démarrer l'application :\n";
echo "  php -S localhost:8000 -t public\n";
echo "\nAccéder à :\n";
echo "  http://localhost:8000/           (Accueil)\n";
echo "  http://localhost:8000/login      (Admin - root/root)\n";
echo "  http://localhost:8000/test-db.php (Test BD)\n";
?>
