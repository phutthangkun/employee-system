<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';

$sql = "SELECT * FROM employee ORDER BY fname ASC";
$result = $con->query($sql);
$count = $result->num_rows;
$order = 1;
?>

<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8" />
  <title>ข้อมูลพนักงาน</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">ข้อมูลพนักงาน</h2>
        <div>
            สวัสดี, <?= htmlspecialchars($_SESSION['username']); ?>
            <a href="logout.php" class="btn btn-danger btn-sm ms-3">ออกจากระบบ</a>
        </div>
    </div>

    <!-- ปุ่มเพิ่มข้อมูล (อยู่ด้านบน) -->
    <div class="mb-3 text-start">
        <a href="insertForm.php" class="btn btn-primary">+ เพิ่มข้อมูล</a>
    </div>

    <!-- Search Form -->
    <form action="searchData.php" method="POST" class="text-center mb-4">
        <label class="fs-3 mb-2"> ข้อมูลพนักงาน </label>
        <input type="text" name="empname" placeholder="ค้นหา" class="form-control mb-2" required>
        <input type="submit" value="ค้นหา" class="btn btn-primary">
    </form>

    <!-- Employee Table -->
    <?php if ($count > 0): ?>
    <form action="multipleDelete.php" method="POST">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>ชื่อ</th>
                    <th>นามสกุล</th>
                    <th>ตำแหน่ง</th>
                    <th>เงินเดือน</th>
                    <th>แก้ไข</th>
                    <th>ลบ</th>
                    <th>เลือก</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $order++ ?></td>
                    <td><?= htmlspecialchars($row['fname']) ?></td>
                    <td><?= htmlspecialchars($row['lname']) ?></td>
                    <td><?= htmlspecialchars($row['department']) ?></td>
                    <td><?= number_format($row['salary'], 2) ?></td>
                    <td>
                        <a href="editQueryString.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a>
                    </td>
                    <td>
                        <a href="deleteQueryString.php?id=<?= $row['id'] ?>" class="btn btn-danger btn-sm"
                           onclick="return confirm('คุณต้องการจะลบใช่หรือไม่?')">ลบ</a>
                    </td>
                    <td>
                        <input type="checkbox" name="idcheck[]" value="<?= $row['id'] ?>" class="form-check-input" />
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- ปุ่มจัดการหลายรายการ -->
        <div class="text-center">
            <input type="submit" value="ลบทั้งหมด" class="btn btn-danger ms-2"
                   onclick="return confirm('คุณต้องการจะลบข้อมูลใช่หรือไม่?')">
            <button type="button" class="btn btn-primary ms-2" onclick="checkAll()">เลือกทั้งหมด</button>
            <button type="button" class="btn btn-warning ms-2" onclick="uncheckAll()">ยกเลิก</button>
        </div>
    </form>
    <?php else: ?>
        <div class="alert alert-warning text-center mt-4">ไม่มีข้อมูลพนักงาน</div>
    <?php endif; ?>
</div>

<!-- Script สำหรับเลือกทั้งหมด/ยกเลิก -->
<script>
function checkAll() {
    let checkboxes = document.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(cb => cb.checked = true);
}

function uncheckAll() {
    let checkboxes = document.querySelectorAll('input[type="checkbox"]');
    checkboxes.forEach(cb => cb.checked = false);
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
