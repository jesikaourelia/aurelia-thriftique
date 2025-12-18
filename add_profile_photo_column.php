<?php
require_once __DIR__ . '/inc/config.php';

// Add profile_photo column to users table
try {
    $query = "ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) DEFAULT NULL AFTER address";
    $pdo->exec($query);
    echo "Profile photo column added successfully!";
} catch (PDOException $e) {
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "Profile photo column already exists.";
    } else {
        echo "Error adding profile photo column: " . $e->getMessage();
    }
}
?>
