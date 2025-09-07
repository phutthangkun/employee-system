<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$fname = $_POST["fname"];
$lname = $_POST["lname"];
$department = $_POST["department"];
$salary = $_POST["salary"];

$stmt = $con->prepare("INSERT INTO employee (fname, lname, department, salary) VALUES (?, ?, ?, ?)");
$stmt->bind_param("sssd", $fname, $lname, $department, $salary);
$result = $stmt->execute();

if ($result) {
    header("Location: index.php");
    exit();
} else {
    echo "Error: " . $con->error;
}
