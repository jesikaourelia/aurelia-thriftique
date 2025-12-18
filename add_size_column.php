<?php
require_once __DIR__ . '/inc/config.php';

try {
    // Add size column to products table
    $sql = "ALTER TABLE products ADD COLUMN size VARCHAR(50) DEFAULT NULL AFTER image";
    $pdo->exec($sql);
    
    echo "Kolom 'size' berhasil ditambahkan ke tabel products.<br>";
    
    // Update existing products with sample sizes
    $updates = [
        1 => 'M',
        2 => 'L', 
        3 => 'S',
        4 => 'M'
    ];
    
    foreach ($updates as $id => $size) {
        $stmt = $pdo->prepare("UPDATE products SET size = :size WHERE id = :id");
        $stmt->execute([':size' => $size, ':id' => $id]);
        echo "Produk ID $id diupdate dengan ukuran $size<br>";
    }
    
    echo "<br>Update selesai!";
    
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
