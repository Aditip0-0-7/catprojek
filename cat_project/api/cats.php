<?php
// api/cats.php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/database.php";

$request_method = $_SERVER['REQUEST_METHOD'];

switch ($request_method) {
    
    // === 1. GET: ดึงข้อมูล ===
    case 'GET':
        header("Content-Type: application/json; charset=UTF-8");
        $sql = "SELECT * FROM CatBreeds ORDER BY id DESC";
        $result = $conn->query($sql);
        $rows = [];
        if($result) {
            while($row = $result->fetch_assoc()) {
                $rows[] = $row;
            }
        }
        echo json_encode($rows, JSON_UNESCAPED_UNICODE);
        break;

    // === 2. POST: เพิ่ม / แก้ไข / ลบ ===
    case 'POST':
        // 🔥 [ส่วนที่เพิ่ม] : เช็คก่อนเลยว่ามี JSON ส่งมาขอ "ลบ" หรือไม่?
        $input_data = json_decode(file_get_contents("php://input"), true);
        
        if (!empty($input_data) && isset($input_data['action']) && $input_data['action'] == 'delete') {
            // ถ้าใช่คำสั่งลบ ให้ลบและจบการทำงานทันที
            $id = $input_data['id'];
            
            // (Optional) ลบรูปภาพทิ้งด้วยก็ได้ ถ้าอยากให้สะอาด
            $sql_img = "SELECT image_url FROM CatBreeds WHERE id = $id";
            $res_img = $conn->query($sql_img);
            if ($res_img->num_rows > 0) {
                $row = $res_img->fetch_assoc();
                if (!empty($row['image_url']) && file_exists("../" . $row['image_url'])) {
                    unlink("../" . $row['image_url']);
                }
            }

            $sql = "DELETE FROM CatBreeds WHERE id = $id";
            if ($conn->query($sql)) {
                echo json_encode(["status" => "success", "message" => "ลบข้อมูลสำเร็จ"]);
            } else {
                echo json_encode(["status" => "error", "message" => "ลบไม่สำเร็จ"]);
            }
            exit; // ⛔ จบการทำงานตรงนี้ ไม่ลงไปทำข้างล่างต่อ
        }

        // --- ถ้าไม่ใช่ JSON (แปลว่าเป็น Form Data ปกติ) ให้ทำข้างล่างนี้ ---

        $id = isset($_POST['id']) ? $_POST['id'] : '';
        $name_th = isset($_POST['name_th']) ? $_POST['name_th'] : '';
        $name_en = isset($_POST['name_en']) ? $_POST['name_en'] : '';
        $description = isset($_POST['description']) ? $_POST['description'] : '';
        $characteristics = isset($_POST['characteristics']) ? $_POST['characteristics'] : '';
        $care_instructions = isset($_POST['care_instructions']) ? $_POST['care_instructions'] : '';
        $is_visible = isset($_POST['is_visible']) ? 1 : 0;
        
        $image_url = isset($_POST['existing_image']) ? $_POST['existing_image'] : '';

        // อัปโหลดรูปใหม่
        if (isset($_FILES['image_file']) && $_FILES['image_file']['error'] == 0) {
            $upload_dir = "../uploads/";
            if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);

            $ext = pathinfo($_FILES['image_file']['name'], PATHINFO_EXTENSION);
            $new_name = time() . "_" . rand(1000, 9999) . "." . $ext;
            
            if (move_uploaded_file($_FILES['image_file']['tmp_name'], $upload_dir . $new_name)) {
                // ลบรูปเก่า
                if (!empty($image_url) && file_exists("../" . $image_url)) {
                    unlink("../" . $image_url);
                }
                $image_url = "uploads/" . $new_name;
            }
        }

        if (!empty($id)) {
            // Update
            $sql = "UPDATE CatBreeds SET name_th='$name_th', name_en='$name_en', description='$description', characteristics='$characteristics', care_instructions='$care_instructions', image_url='$image_url', is_visible='$is_visible' WHERE id=$id";
            $msg = "แก้ไขข้อมูลเรียบร้อย";
        } else {
            // Insert (จะทำงานก็ต่อเมื่อไม่ใช่การลบ และมีข้อมูลมา)
            $sql = "INSERT INTO CatBreeds (name_th, name_en, description, characteristics, care_instructions, image_url, is_visible) VALUES ('$name_th', '$name_en', '$description', '$characteristics', '$care_instructions', '$image_url', '$is_visible')";
            $msg = "เพิ่มข้อมูลเรียบร้อย";
        }

        if ($conn->query($sql)) {
            echo json_encode(["status" => "success", "message" => $msg], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(["status" => "error", "message" => $conn->error], JSON_UNESCAPED_UNICODE);
        }
        break;
}
?>