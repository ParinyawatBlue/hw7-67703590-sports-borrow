<?php
session_start();

// ล้างข้อมูล Session ทั้งหมด
$_SESSION = array();

// ทำลาย Session
session_destroy();

// ส่งกลับไปที่หน้า index.php (ถอยหลัง 1 โฟลเดอร์เพราะไฟล์นี้อยู่ใน controllers)
header("Location: ../index.php");
exit;
?>