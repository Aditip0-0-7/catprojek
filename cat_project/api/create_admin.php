<?php
// api/create_admin.php
header("Content-Type: text/html; charset=UTF-8");
require_once "../config/database.php";

// --------------------------------------------------------
// 1. เปลี่ยนชื่อและรหัสผ่าน ของคนใหม่ ตรงนี้!
// --------------------------------------------------------
$username = "admin";  // <--- ใส่ชื่อใหม่ (ห้ามซ้ำคนเดิม)
$password_raw = "1234"; // <--- ใส่รหัสใหม่
// --------------------------------------------------------

$password_hashed = password_hash($password_raw, PASSWORD_DEFAULT);

// 2. เพิ่ม column 'role' เข้าไปใน SQL และกำหนดค่าเป็น 'admin'
$sql = "INSERT INTO Users (username, password, role) VALUES ('$username', '$password_hashed', 'admin')";

if ($conn->query($sql) === TRUE) {
    echo "<h1>✅ สร้าง Admin ใหม่สำเร็จ!</h1>";
    echo "User: <b>$username</b><br>";
    echo "Pass: <b>$password_raw</b><br>";
    echo "Role: <b>admin</b> (พร้อมใช้งานทันที)<br><br>";
    echo "<a href='../login.html'>ไปหน้า Login</a>";
} else {
    echo "Error: " . $conn->error;
}
?>