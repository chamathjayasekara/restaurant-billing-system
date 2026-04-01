<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=pos_db', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $hash = '$2y$10$JGexGCuj.dS6TzgBNJgS7.N33.k.o3NiuHzXw/UglqZfi0SAqm7Ne';
    $stmt = $pdo->prepare("INSERT IGNORE INTO users (username, password, role) VALUES ('mokdd', ?, 'Admin')");
    $stmt->execute([$hash]);
    echo "Import Successful\n";
} catch (PDOException $e) {
    echo "Connection or Execution failed: " . $e->getMessage() . "\n";
}

