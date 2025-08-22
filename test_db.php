<?php
echo "Testing MySQL connection...\n";

// Test different connection scenarios
$tests = [
    ['host' => 'localhost', 'user' => 'root', 'pass' => ''],
    ['host' => '127.0.0.1', 'user' => 'root', 'pass' => ''],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'password'],
    ['host' => 'localhost', 'user' => 'root', 'pass' => 'root'],
];

foreach ($tests as $i => $config) {
    echo "\nTest " . ($i + 1) . ": ";
    echo "Host={$config['host']}, User={$config['user']}, Pass=" . ($config['pass'] ? '***' : 'empty') . "\n";
    
    try {
        $dsn = "mysql:host={$config['host']};port=3306";
        $pdo = new PDO($dsn, $config['user'], $config['pass']);
        echo "✅ Connection successful!\n";
        
        // Try to show databases
        $stmt = $pdo->query("SHOW DATABASES");
        $databases = $stmt->fetchAll(PDO::FETCH_COLUMN);
        echo "Available databases: " . implode(', ', $databases) . "\n";
        
        // Check if pos_system database exists
        if (in_array('pos_system', $databases)) {
            echo "✅ pos_system database exists!\n";
        } else {
            echo "⚠️  pos_system database not found. Available: " . implode(', ', $databases) . "\n";
        }
        
        break; // If successful, we found the right credentials
        
    } catch (Exception $e) {
        echo "❌ Failed: " . $e->getMessage() . "\n";
    }
} 