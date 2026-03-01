<?php
// เริ่มต้น Session สำหรับเก็บข้อมูลผู้ใช้
session_start();

// ดึงไฟล์ตั้งค่าฐานข้อมูล (ถอยหลัง 1 โฟลเดอร์เพื่อเข้า config)
require_once '../config/db.php';

// ตั้งค่า Header ให้เป็น JSON
header('Content-Type: application/json');

// ตรวจสอบว่าเป็น POST Request หรือไม่
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // ตรวจสอบว่ากรอกข้อมูลครบหรือไม่
    if (empty($username) || empty($password)) {
        echo json_encode(['status' => 'error', 'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน']);
        exit;
    }

    try {
        // ค้นหาข้อมูลผู้ใช้จากฐานข้อมูล (ใช้ Prepared Statement ป้องกัน SQL Injection)
        $sql = "SELECT id, username, password_hash, full_name, role FROM users WHERE username = :username LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        
        $user = $stmt->fetch();

        // ตรวจสอบว่าพบผู้ใช้ และรหัสผ่านที่ Hash ไว้ตรงกันหรือไม่
        if ($user && password_verify($password, $user['password_hash'])) {
            
            // บันทึกข้อมูลลง Session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];

            // ส่ง JSON กลับไปบอก AJAX ว่าสำเร็จ
            echo json_encode([
                'status' => 'success', 
                'message' => 'ยินดีต้อนรับคุณ ' . $user['full_name'],
                'role' => $user['role']
            ]);

        } else {
            // กรณีรหัสผ่านผิด หรือไม่พบผู้ใช้
            echo json_encode(['status' => 'error', 'message' => 'ชื่อผู้ใช้งานหรือรหัสผ่านไม่ถูกต้อง']);
        }

    } catch (PDOException $e) {
        // จับ Error ของ Database
        echo json_encode(['status' => 'error', 'message' => 'เกิดข้อผิดพลาด: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request']);
}
?>