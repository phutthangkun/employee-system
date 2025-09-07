<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$id = $_POST['id'];
$fname = $_POST['fname'];
$lname = $_POST['lname'];
$department = $_POST['department'];
$salary = $_POST['salary'];

$stmt = $con->prepare("UPDATE employee SET fname = ?, lname = ?, department = ?, salary = ? WHERE id = ?");
$stmt->bind_param("sssdi", $fname, $lname, $department, $salary, $id);
$result = $stmt->execute();

if ($result) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $con->error;
}
