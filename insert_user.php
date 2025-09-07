<?php
require 'db.php';

$username = 'admin';
$password = '123456';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
$stmt->bind_param("ss", $username, $hashed_password);

if ($stmt->execute()) {
    echo "เพิ่มผู้ใช้เรียบร้อยแล้ว";
} else {
    echo "ผิดพลาด: " . $stmt->error;
}
?>
