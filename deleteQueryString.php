<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // เตรียมคำสั่งลบข้อมูล employee
    $stmt = $con->prepare("DELETE FROM employee WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    // หลังลบเสร็จ redirect กลับหน้าแสดงข้อมูลพนักงาน
    header("Location: index.php"); // เปลี่ยน yourEmployeePage.php เป็นชื่อไฟล์ของคุณ เช่น employee.php หรือ index.php
    exit();
} else {
    // ถ้าไม่มี id มาก็กลับไปหน้าเดิมเลย
    header("Location: index.php");
    exit();
}
?>
