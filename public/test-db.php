<?php
/**
 * Script de test de la connexion à la base de données
 * Accédez à : http://localhost:8000/test-db.php
 */

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/app/db.php';

try {
    $connection = db();
    echo "<h1>✅ Connexion à la base de données réussie !</h1>";
    
    // Vérifier la table Articlephp
    $stmt = $connection->query("SHOW TABLES LIKE 'Articlephp'");
    if ($stmt->rowCount() > 0) {
        echo "<p>✅ Table <code>Articlephp</code> trouvée</p>";
        
        // Afficher les articles
        $articles = $connection->query("SELECT * FROM Articlephp")->fetchAll(PDO::FETCH_ASSOC);
        echo "<p>Nombre d'articles : <strong>" . count($articles) . "</strong></p>";
        
        if (!empty($articles)) {
            echo "<table border='1' style='margin-top: 20px; border-collapse: collapse;'>";
            echo "<tr><th>ID</th><th>Titre</th><th>Description</th><th>Prix</th><th>Stock</th></tr>";
            foreach ($articles as $article) {
                echo "<tr>";
                echo "<td>{$article['id']}</td>";
                echo "<td>{$article['titre']}</td>";
                echo "<td>" . substr($article['description'], 0, 50) . "...</td>";
                echo "<td>{$article['prix']} €</td>";
                echo "<td>{$article['qteStocks']}</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
    } else {
        echo "<p>⚠️ Table <code>Articlephp</code> non trouvée</p>";
    }
    
} catch (PDOException $e) {
    echo "<h1>❌ Erreur de connexion à la base de données</h1>";
    echo "<p><code>" . htmlspecialchars($e->getMessage()) . "</code></p>";
    echo "<hr>";
    echo "<p>Vérifiez votre fichier <code>.env</code> :</p>";
    echo "<pre>";
    if (file_exists(__DIR__ . '/.env')) {
        echo htmlspecialchars(file_get_contents(__DIR__ . '/.env'));
    } else {
        echo "Fichier .env non trouvé. Créez-le à partir de .env.example";
    }
    echo "</pre>";
}
?>
