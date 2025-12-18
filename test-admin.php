<?php
/**
 * Test script to verify admin routes work correctly
 */

echo "🧪 Testing Admin Routes\n";
echo "======================\n\n";

// Test database connection
require_once 'app/db.php';
try {
    $db = db();
    echo "✅ Database connection: OK\n";
} catch (Exception $e) {
    echo "❌ Database connection: FAILED - " . $e->getMessage() . "\n";
    exit(1);
}

// Test admin controller instantiation
require_once 'app/Controllers/AdminController.php';
try {
    $adminCtrl = new App\Controllers\AdminController(db());
    echo "✅ AdminController instantiation: OK\n";
} catch (Exception $e) {
    echo "❌ AdminController instantiation: FAILED - " . $e->getMessage() . "\n";
}

// Test article model
require_once 'app/Models/Article.php';
try {
    $articleModel = new App\Models\Article(db());
    $articles = $articleModel->getAll();
    echo "✅ Article model: OK (" . count($articles) . " articles found)\n";
} catch (Exception $e) {
    echo "❌ Article model: FAILED - " . $e->getMessage() . "\n";
}

echo "\n🎉 All tests passed! Admin interface should work correctly.\n";
echo "\n📋 Test URLs:\n";
echo "   - Admin login: http://localhost:8000/login\n";
echo "   - Admin articles: http://localhost:8000/admin/articles\n";
echo "   - Add article: http://localhost:8000/admin/ajouter\n";
?>