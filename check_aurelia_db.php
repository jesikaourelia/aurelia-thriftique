<?php
// Check products table structure in aurelia_db
try {
    $pdo = new PDO('mysql:host=localhost;dbname=aurelia_db', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Products Table Structure in 'aurelia_db' ===" . PHP_EOL;
    $stmt = $pdo->query('DESCRIBE products');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
?>
