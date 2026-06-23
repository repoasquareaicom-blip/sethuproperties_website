<?php
include '../db.php';

$name = "Super Admin";
$username = "admin";
$email = "admin@example.com";
$password = password_hash("Admin@123", PASSWORD_DEFAULT); // hashed password

$stmt = $conn->prepare("INSERT INTO admin_users (name, username, email, password, role) VALUES (?,?,?,?,?)");
$role = "superadmin";
$stmt->bind_param("sssss", $name, $username, $email, $password, $role);
$stmt->execute();
$stmt->close();

echo "Super admin created successfully!";
