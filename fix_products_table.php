<?php
// Add is_active column to products table
try {
    $pdo = new PDO('mysql:host=localhost;dbname=aurelia_db', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "=== Adding is_active column to products table ===" . PHP_EOL;
    
    // Check if column already exists
    $stmt = $pdo->query("SHOW COLUMNS FROM products LIKE 'is_active'");
    if ($stmt->rowCount() > 0) {
        echo "Column 'is_active' already exists!" . PHP_EOL;
    } else {
        // Add the column
        $sql = "ALTER TABLE products ADD COLUMN is_active TINYINT(1) DEFAULT 1 AFTER category";
        $pdo->exec($sql);
        echo "Column 'is_active' added successfully!" . PHP_EOL;
    }
    
    echo PHP_EOL . "=== Updated Products Table Structure ===" . PHP_EOL;
    $stmt = $pdo->query('DESCRIBE products');
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo $row['Field'] . ' - ' . $row['Type'] . PHP_EOL;
    }
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
?>
