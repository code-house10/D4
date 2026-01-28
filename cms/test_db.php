<?php
try {
    $pdo = new PDO('mysql:host=127.0.0.1;dbname=d4_cms', 'root', '');
    echo "Connected successfully!\n";
    $result = $pdo->query("SHOW TABLES");
    foreach ($result as $row) {
        print_r($row);
    }
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
