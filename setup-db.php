<?php
/**
 * Database Setup Script
 * This script creates the database and table if they don't exist
 * Run this ONCE to initialize your database
 */

require_once 'vendor/autoload.php';
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$db_host = $_ENV['DB_HOST'];
$db_user = $_ENV['DB_USER'];
$db_pass = $_ENV['DB_PASS'];
$db_name = $_ENV['DB_NAME'];

echo "🔧 Database Setup Script\n";
echo "========================\n\n";

// Step 1: Connect to MySQL without specifying database
echo "Step 1: Connecting to MySQL server...\n";
try {
    $pdo = new PDO(
        "mysql:host={$db_host}",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✅ Connected to MySQL server\n\n";
} catch (PDOException $e) {
    echo "❌ Failed to connect to MySQL: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 2: Create database if it doesn't exist
echo "Step 2: Creating database '{$db_name}'...\n";
try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "✅ Database '{$db_name}' ready\n\n";
} catch (PDOException $e) {
    echo "❌ Failed to create database: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 3: Connect to the created database
echo "Step 3: Connecting to database '{$db_name}'...\n";
try {
    $pdo = new PDO(
        "mysql:host={$db_host};dbname={$db_name}",
        $db_user,
        $db_pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    echo "✅ Connected to database\n\n";
} catch (PDOException $e) {
    echo "❌ Failed to connect to database: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 4: Create Articlephp table
echo "Step 4: Creating 'Articlephp' table...\n";
try {
    $sql = "CREATE TABLE IF NOT EXISTS Articlephp (
        id INT PRIMARY KEY AUTO_INCREMENT,
        titre VARCHAR(255) NOT NULL,
        description TEXT,
        prix DECIMAL(10, 2) NOT NULL,
        url VARCHAR(255),
        qteStocks INT NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )";
    
    $pdo->exec($sql);
    echo "✅ Table 'Articlephp' created\n\n";
} catch (PDOException $e) {
    echo "❌ Failed to create table: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 5: Insert sample data
echo "Step 5: Inserting sample football jerseys...\n";
try {
    $pdo->exec("SET FOREIGN_KEY_CHECKS=0;");
    $pdo->exec("TRUNCATE TABLE Articlephp;");
    
    $sql = "INSERT INTO Articlephp (id, titre, description, prix, url, qteStocks) VALUES
        (1, 'Maillot France Domicile 2024', 'Maillot officiel de l''équipe de France. Coupe confortable, technologie respirante.', 89.99, 'maillot_france.jpg', 50),
        (2, 'Maillot Espagne Extérieur 2024', 'Maillot extérieur de l''équipe d''Espagne. Design moderne avec bandes rouges et bleues.', 79.99, 'maillot_espagne.jpg', 35),
        (3, 'Maillot Allemagne Domicile 2024', 'Maillot traditionnel allemand noir. Coupe ergonomique et tissu de haute qualité.', 84.99, 'maillot_allemagne.jpg', 28),
        (4, 'Maillot Italie Rose 2024', 'Célèbre maillot rose de l''équipe italienne (Azzurri). Authentique et officiel.', 87.99, 'maillot_italie.jpg', 40),
        (5, 'Maillot Brésil Jaune 2024', 'Iconic yellow jersey du Brasil. Qualité premium avec broderies détaillées.', 92.99, 'maillot_bresil.jpg', 60)";
    
    $pdo->exec($sql);
    echo "✅ Inserted 5 sample products\n\n";
} catch (PDOException $e) {
    echo "❌ Failed to insert data: " . $e->getMessage() . "\n";
    exit(1);
}

// Step 6: Verify data
echo "Step 6: Verifying data...\n";
try {
    $result = $pdo->query("SELECT * FROM Articlephp");
    $count = $result->rowCount();
    echo "✅ Database contains {$count} products\n\n";
    
    echo "Products in database:\n";
    while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
        echo "  - ID {$row['id']}: {$row['titre']} ({$row['qteStocks']} in stock)\n";
    }
} catch (PDOException $e) {
    echo "❌ Failed to verify data: " . $e->getMessage() . "\n";
    exit(1);
}

echo "\n✅ Database setup completed successfully!\n";
echo "🚀 You can now start the server with: php -S localhost:8000 -t public\n";
