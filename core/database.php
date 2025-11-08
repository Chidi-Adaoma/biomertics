<?php
// core/database.php
require_once 'config.php';

function get_db_connection() {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        
        // Initial setup for the simulated device and branch
        $stmt = $pdo->prepare("INSERT IGNORE INTO devices (device_uuid, branch, model, last_seen) VALUES (?, ?, ?, NOW())");
        $stmt->execute([BRANCH_DEVICE_UUID, 'FCMB Brass Road Aba', 'Simulated aHash-Scanner']);
        
        return $pdo;
    } catch (PDOException $e) {
        die("Connection failed: " . $e->getMessage());
    }
}
?>