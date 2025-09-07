<?php
// กำหนดรหัสผ่านแบบข้อความธรรมดา (plain text) ที่ต้องการแปลงเป็น hash
$password_plain = '123456';  // <-- แก้เป็นรหัสผ่านที่คุณต้องการตั้ง

// สร้างรหัสผ่านแบบ hash ด้วยฟังก์ชัน password_hash()
$hash = password_hash($password_plain, PASSWORD_DEFAULT);

// แสดงผลรหัสผ่านแบบ hash ที่ได้
echo "รหัสผ่านที่แฮชแล้ว: <br>";
echo $hash;
?>
