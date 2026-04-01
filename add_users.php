<?php
$conn = new mysqli("localhost", "root", "", "pos_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$username = 'Admin';
$password = '$2y$10$mcTvkPneaUb7b/LNK3w0N.B7Wtpc6ZcF5df3aVMgj2HrJnr12hzn.';
$role = 'Admin';
$sql = "INSERT IGNORE INTO users (username, password, role) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $username, $password, $role);
if ($stmt->execute()) {
    echo "User $username added successfully!\n";
} else {
    echo "Error: " . $stmt->error . "\n";
}

$username2 = 'admin';
$password2 = '$2y$10$klva67NWS3OUCWxz85Feuu9iFbYrv5epDhB8pUqq.Wlx3YEdr6gLq';
$stmt->bind_param("sss", $username2, $password2, $role);
$stmt->execute();

$username3 = 'mokdd';
$password3 = '$2y$10$JGexGCuj.dS6TzgBNJgS7.N33.k.o3NiuHzXw/UglqZfi0SAqm7Ne';
$stmt->bind_param("sss", $username3, $password3, $role);
$stmt->execute();

$stmt->close();
$conn->close();
