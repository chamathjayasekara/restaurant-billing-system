<?php
$conn = new mysqli("localhost", "root", "", "pos_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$username = 'mokdd';
$password = '$2y$10$JGexGCuj.dS6TzgBNJgS7.N33.k.o3NiuHzXw/UglqZfi0SAqm7Ne';
$role = 'Admin';
$sql = "INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $password, $role);
if ($stmt->execute()) {
    echo "User $username added successfully!\n";
} else {
    echo "Error: " . $stmt->error . "\n";
}
$stmt->close();
$conn->close();
