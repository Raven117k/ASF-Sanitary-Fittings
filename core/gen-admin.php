<?php
include 'conn.php';

$username = 'admin';
$password = 'admin123';
$email = 'admin@asfsanitary.com';
$full_name = 'System Administrator';

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert into database
$stmt = $conn->prepare("INSERT INTO users (username, password, email, full_name, role) VALUES (?, ?, ?, ?, 'admin')");
$stmt->bind_param("ssss", $username, $hashed_password, $email, $full_name);

if ($stmt->execute()) {
    echo "Admin user created successfully!\n";
    echo "Username: admin\n";
    echo "Password: admin123\n";
} else {
    echo "Error: " . $stmt->error . "\n";
}

$stmt->close();
$conn->close();
?>