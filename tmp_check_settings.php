<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=pos_db', 'root', '');
    $stmt = $pdo->query('SELECT id FROM settings ORDER BY id ASC LIMIT 1');
    $id = $stmt->fetchColumn();
    echo "Settings ID: " . ($id ?: 'None');
} catch (Exception $e) {
    echo $e->getMessage();
}
?>
