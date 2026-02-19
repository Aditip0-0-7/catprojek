<?php
// api/login.php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once "../config/database.php";

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->username) && !empty($data->password)) {
    $username = $conn->real_escape_string($data->username);
    $password_input = $data->password;

    // 1. แก้ชื่อตารางเป็น Users (ตัวใหญ่) และดึง column 'role' มาด้วย
    $sql = "SELECT id, username, password, role FROM Users WHERE username = '$username'";
    $result = $conn->query($sql);

    if($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // 2. ตรวจสอบรหัสผ่าน
        if(password_verify($password_input, $row['password'])) {
            
            // ผ่าน! เก็บ session ทั้ง ID และ Role
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = $row['role']; // สำคัญ! เอาไว้เช็คว่าเป็น Admin ไหม

            echo json_encode([
                "status" => "success", 
                "message" => "เข้าสู่ระบบสำเร็จ!",
                "role" => $row['role'] // ส่งกลับไปบอกหน้าเว็บด้วย
            ]);
            
        } else {
            echo json_encode(["status" => "error", "message" => "รหัสผ่านไม่ถูกต้อง"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "ไม่พบผู้ใช้งานนี้"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "กรุณากรอกข้อมูลให้ครบ"]);
}
?>