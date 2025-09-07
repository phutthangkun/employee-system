<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <title>เพิ่มข้อมูลพนักงาน</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
  <h2 class="text-center">| เพิ่มข้อมูลพนักงาน |</h2>
  <form action="insertData.php" method="POST">
    <div class="mb-3">
      <label for="fname" class="form-label">ชื่อ</label>
      <input type="text" name="fname" id="fname" class="form-control" required />
    </div>
    <div class="mb-3">
      <label for="lname" class="form-label">นามสกุล</label>
      <input type="text" name="lname" id="lname" class="form-control" required />
    </div>
    <div class="mb-3">
      <label for="department" class="form-label">ตำแหน่ง</label>
      <input type="text" name="department" id="department" class="form-control" required />
    </div>
    <div class="mb-3">
      <label for="salary" class="form-label">เงินเดือน</label>
      <input type="number" step="0.01" name="salary" id="salary" class="form-control" required />
    </div>
    <div class="text-center">
      <button type="submit" class="btn btn-success">บันทึกข้อมูล</button>
      <a href="index.php" class="btn btn-secondary">กลับหน้าหลัก</a>
    </div>
  </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
