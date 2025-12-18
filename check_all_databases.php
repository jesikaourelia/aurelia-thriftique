<?php
// Check available databases and then products table structure
try {
    $pdo = new PDO('mysql:host=localhost', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Available Databases ===" . PHP_EOL;
    $stmt = $pdo->query('SHOW DATABASES');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Database'] . PHP_EOL;
    }
    
    // Try to connect to common database names
    $databases = ['aurelia_thriftique', 'aurelia-thriftique', 'thriftique', 'aurelia'];
    
    foreach ($databases as $db) {
        try {
            $pdo2 = new PDO("mysql:host=localhost;dbname=$db", 'root', '');
            $pdo2->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            echo PHP_EOL . "=== Products Table Structure in '$db' ===" . PHP_EOL;
            $stmt2 = $pdo2->query('DESCRIBE products');
            while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
                echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
            }
            break;
        } catch (PDOException $e) {
            continue;
        }
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
?>
