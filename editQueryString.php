<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require 'db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit();
}

$stmt = $con->prepare("SELECT * FROM employee WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();

if (!$employee) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <title>แก้ไขข้อมูลพนักงาน</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
  <h2 class="text-center"> แก้ไขข้อมูลพนักงาน </h2>
  <form action="updateData.php" method="POST">
    <input type="hidden" name="id" value="<?= $employee['id'] ?>" />
    <div class="mb-3">
      <label for="fname" class="form-label">ชื่อ</label>
      <input type="text" name="fname" id="fname" class="form-control" value="<?= htmlspecialchars($employee['fname']) ?>" required />
    </div>
    <div class="mb-3">
      <label for="lname" class="form-label">นามสกุล</label>
      <input type="text" name="lname" id="lname" class="form-control" value="<?= htmlspecialchars($employee['lname']) ?>" required />
    </div>
    <div class="mb-3">
      <label for="department" class="form-label">ตำแหน่ง</label>
      <input type="text" name="department" id="department" class="form-control" value="<?= htmlspecialchars($employee['department']) ?>" required />
    </div>
    <div class="mb-3">
      <label for="salary" class="form-label">เงินเดือน</label>
      <input type="number" step="0.01" name="salary" id="salary" class="form-control" value="<?= $employee['salary'] ?>" required />
    </div>
    <div class="text-center">
      <button type="submit" class="btn btn-primary">อัปเดตข้อมูล</button>
      <a href="index.php" class="btn btn-secondary">กลับหน้าหลัก</a>
    </div>
  </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
