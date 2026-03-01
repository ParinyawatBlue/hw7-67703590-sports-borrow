<?php
session_start();
require_once '../config/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
    exit;
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'read':
            $stmt = $conn->prepare("SELECT * FROM equipments ORDER BY id DESC");
            $stmt->execute();
            $data = $stmt->fetchAll();
            echo json_encode(['status' => 'success', 'data' => $data]);
            break;

        case 'create':
            $name = trim($_POST['name']);
            $desc = trim($_POST['description'] ?? '');
            $qty = (int)$_POST['total_qty'];
            $image_url = trim($_POST['image_url'] ?? ''); 

            if (empty($name) || $qty <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกชื่อและจำนวนให้ถูกต้อง']);
                exit;
            }

            // แก้ไข: แยกชื่อตัวแปรเป็น :total_qty และ :available_qty
            $stmt = $conn->prepare("INSERT INTO equipments (name, description, total_qty, available_qty, image_url) VALUES (:name, :desc, :total_qty, :available_qty, :image_url)");
            $stmt->execute([
                ':name' => $name, 
                ':desc' => $desc, 
                ':total_qty' => $qty, 
                ':available_qty' => $qty, // ส่งค่าซ้ำอีกรอบให้ตรงกับ Placeholder
                ':image_url' => $image_url
            ]);
            
            echo json_encode(['status' => 'success', 'message' => 'เพิ่มอุปกรณ์สำเร็จ']);
            break;

        case 'update':
            $id = (int)$_POST['id'];
            $name = trim($_POST['name']);
            $desc = trim($_POST['description'] ?? '');
            $qty = (int)$_POST['total_qty'];
            $image_url = trim($_POST['image_url'] ?? ''); 

            if (empty($id) || empty($name) || $qty <= 0) {
                echo json_encode(['status' => 'error', 'message' => 'ข้อมูลไม่ครบถ้วน']);
                exit;
            }

            // แก้ไข: แยกชื่อตัวแปรเป็น :total_qty และ :available_qty
            $stmt = $conn->prepare("UPDATE equipments SET name = :name, description = :desc, total_qty = :total_qty, available_qty = :available_qty, image_url = :image_url WHERE id = :id");
            $stmt->execute([
                ':name' => $name, 
                ':desc' => $desc, 
                ':total_qty' => $qty, 
                ':available_qty' => $qty, // ส่งค่าซ้ำอีกรอบ
                ':image_url' => $image_url, 
                ':id' => $id
            ]);

            echo json_encode(['status' => 'success', 'message' => 'อัปเดตข้อมูลสำเร็จ']);
            break;

        case 'delete':
            $id = (int)$_POST['id'];
            $stmt = $conn->prepare("DELETE FROM equipments WHERE id = :id");
            $stmt->execute([':id' => $id]);
            echo json_encode(['status' => 'success', 'message' => 'ลบอุปกรณ์เรียบร้อยแล้ว']);
            break;

        default:
            echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . $e->getMessage()]);
}
?>