<?php
// เพิ่ม session_start() ไว้ บรรทัดบนสุด
session_start();

// ดึงการเชื่อมต่อฐานข้อมูล (สมมติว่าไฟล์นี้สร้างตัวแปร $con)
include('connect.php'); 

// รับค่าจากฟอร์ม login (ควรใช้ ?? '' เพื่อความปลอดภัย แต่ในที่นี้ใช้ตรงตามโค้ดเดิม)
$username = $_POST['username']; // ใช้ username ในการค้นหา
$password = $_POST['password'];

// ตรวจสอบการเชื่อมต่อ (จากโค้ดเดิมของคุณ)
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// 1. แก้ไข SQL (ป้องกัน SQL Injection) และดึงข้อมูล
// เราจะค้นหาด้วย username เท่านั้น เพื่อดึงรหัสผ่านที่ถูก hash มาเปรียบเทียบ

$sql = "SELECT * FROM customer WHERE username = ?"; // แก้จาก customers เป็น customer ตามตารางที่คุณใช้
$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Query failed during preparation: " . mysqli_error($con));
}

// 's' สำหรับ string (username)
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

// รับชุดผลลัพธ์
$result = mysqli_stmt_get_result($stmt);

// 2. แก้ไขการตรวจสอบ (ใช้ password_verify)
if ($row = mysqli_fetch_assoc($result)) {
    // -- พบผู้ใช้ (ด้วย username) --
    
    // $row['password'] คือรหัสผ่านที่ถูก hash ไว้จากฐานข้อมูล
    // $password คือรหัสผ่านที่ผู้ใช้กรอกในฟอร์ม
    
    if (password_verify($password, $row['password'])) {
        // ** รหัสผ่านถูกต้อง!! **
        
        // NEW SKILL: เก็บข้อมูลผู้ใช้ลง Session
        // หมายเหตุ: ผมใช้ 'cus_id' และ 'fullname' ตามชื่อคอลัมน์ที่คาดว่ามีในตาราง customer
        $_SESSION['cus_id'] = $row['cus_id']; // ต้องมีคอลัมน์ cus_id
        $_SESSION['fullname'] = $row['fullname']; // ต้องมีคอลัมน์ fullname
        $_SESSION['username'] = $row['username']; 
        
        // ส่งผู้ใช้ไปหน้า profile (ส่วนที่ 3)
        mysqli_stmt_close($stmt);
        mysqli_close($con);
        header('Location: profile.php');
        exit();

    } else {
        // รหัสผ่านผิด
        mysqli_stmt_close($stmt);
        mysqli_close($con);
        echo "<script>alert('รหัสผ่านไม่ถูกต้อง'); window.history.back();</script>";
        exit();
    }

} else {
    // ไม่พบ username นี้ในระบบ
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    echo "<script>alert('ไม่พบชื่อผู้ใช้งานนี้ในระบบ'); window.history.back();</script>";
    exit();
}

mysqli_stmt_close($stmt);
mysqli_close($con);
?>