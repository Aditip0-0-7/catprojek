<?php
// config/database.php
$host = "localhost";
$username = "it67040233118"; // หรือ user ของคุณ
$password = "S4D9R0I1";     // หรือ password ของคุณ
$db = "it67040233118";

$conn = new mysqli($host, $username, $password, $db);
$conn->set_charset("utf8"); // เพิ่มบรรทัดนี้เพื่อรองรับภาษาไทย

if ($conn->connect_error) {
    die(json_encode([
        "status" => 500,
        "message" => "Database connection failed: " . $conn->connect_error
    ]));
}
?>