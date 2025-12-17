<?php

/**
 * Script to create testing database
 * Run: php create-test-db.php
 */

$host = 'localhost';
$username = 'root';
$password = '';
$database = 'projek1';

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create database if not exists
    $sql = "CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $pdo->exec($sql);

    echo "✅ Database '$database' created successfully!\n";
    echo "📝 Database is ready for testing.\n";
    echo "\nYou can now run tests with: php artisan test\n";

} catch (PDOException $e) {
    echo "❌ Error creating database: " . $e->getMessage() . "\n";
    exit(1);
}
