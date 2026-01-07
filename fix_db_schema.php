<?php
require_once 'config/database.php';

try {
    $pdo = getConnection();
    echo "Connected successfully.<br>";

    // Add shipping_amount to orders table
    try {
        $pdo->exec("ALTER TABLE orders ADD COLUMN shipping_amount DECIMAL(10,2) DEFAULT 0 AFTER tax_amount");
        echo "Successfully added 'shipping_amount' column to 'orders' table.<br>";
    } catch (PDOException $e) {
        // Column might already exist or other error
        echo "Notice: " . $e->getMessage() . "<br>";
    }

    echo "Database update complete.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
