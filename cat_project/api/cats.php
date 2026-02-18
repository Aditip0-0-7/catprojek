<?php
// api/cats.php

// 1. ตั้งค่า Header (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// เชื่อมต่อฐานข้อมูล
require_once "../config/database.php";

$request_method = $_SERVER['REQUEST_METHOD'];

switch ($request_method) {
    
    // === 1. GET: ดึงข้อมูล (แสดงผลสวยงาม) ===
    case 'GET':
        header("Content-Type: application/json; charset=UTF-8");

        if (isset($_GET['id'])) {
            $id = $_GET['id'];
            $sql = "SELECT * FROM CatBreeds WHERE id = $id";
        } else {
            $sql = "SELECT * FROM CatBreeds ORDER BY id DESC";
        }
        
        $result = $conn->query($sql);
        $rows = [];
        while($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        // JSON_UNESCAPED_UNICODE = ภาษาไทยไม่เป็นต่างดาว
        // JSON_PRETTY_PRINT = จัดย่อหน้าสวยงามเหมือนใน Postman
        echo json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        break;

// === 2. POST: เพิ่ม หรือ แก้ไข (รองรับรูปภาพ + ลบรูปเก่า) ===
    case 'POST':
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        $name_th = isset($_POST['name_th']) ? $_POST['name_th'] : '';
        $name_en = isset($_POST['name_en']) ? $_POST['name_en'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';
        $characteristics = isset($_POST['characteristics']) ? $_POST['characteristics'] : '';
        $care_instructions = isset($_POST['care_instructions']) ? $_POST['care_instructions'] : '';
        $is_visible = isset($_POST['is_visible']) ? 1 : 0;
        
        // รูปภาพ
        $image_url = isset($_POST['existing_image']) ? $_POST['existing_image'] : '';

        // ถ้ามีการอัปโหลดรูปใหม่
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            
            $upload_dir = "../uploads/";
            $db_path_prefix = "uploads/";

            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
            $new_name = time() . "_" . rand(1000, 9999) . "." . $ext;
            
            $target_file_system = $upload_dir . $new_name;
            $target_db = $db_path_prefix . $new_name;

            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $target_file_system)) {
                
                // --- จุดที่เพิ่ม: ลบรูปเก่าทิ้ง ---
                if (!empty($image_url)) {
                    $old_file_path = "../" . $image_url;
                    if (file_exists($old_file_path)) {
                        unlink($old_file_path); // ลบไฟล์เก่าออกจากโฟลเดอร์
                    }
                }
                // -----------------------------
                
                $image_url = $target_db; // อัปเดตตัวแปรเป็นชื่อไฟล์ใหม่
            }
        }

        // บันทึกลงฐานข้อมูล
        if (!empty($id)) {
            $sql = "UPDATE CatBreeds SET 
                    name_th='$name_th', 
                    name_en='$name_en', 
                    description='$description',
                    characteristics='$characteristics',
                    care_instructions='$care_instructions',
                    image_url='$image_url',
                    is_visible='$is_visible'
                    WHERE id=$id";
            $msg = "แก้ไขข้อมูลเรียบร้อย";
        } else {
            $sql = "INSERT INTO CatBreeds (name_th, name_en, description, characteristics, care_instructions, image_url, is_visible) 
                    VALUES ('$name_th', '$name_en', '$description', '$characteristics', '$care_instructions', '$image_url', '$is_visible')";
            $msg = "เพิ่มข้อมูลเรียบร้อย";
        }

        if ($conn->query($sql)) {
            echo json_encode(["status" => 200, "message" => $msg], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        } else {
            echo json_encode(["status" => 500, "message" => "Error: " . $conn->error], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        }
        break;
}
?>