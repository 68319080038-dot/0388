<?php
// 1. INCLUDE CONNECT.PHP
// ไฟล์นี้สร้างตัวแปรเชื่อมต่อฐานข้อมูล $con
include('connect.php'); 

// ตรวจสอบว่าเชื่อมต่อฐานข้อมูลสำเร็จหรือไม่
if (mysqli_connect_errno()) {
    die("❌ Error: การเชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}
// ตั้งค่า charset เพื่อรองรับภาษาไทย
mysqli_set_charset($con, "utf8");

// 2. รับค่าทั้งหมดจาก $_POST พร้อมป้องกัน Error
$username = $_POST['username'] ?? '';
$phone = $_POST['phone'] ?? '';
$fullname = $_POST['fullname'] ?? ''; 
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// 3. ใช้ IF-ELSE (ตรวจสอบข้อมูล)

// 3.1. ตรวจสอบว่ากรอกครบหรือไม่
if (empty($username) || empty($phone) || empty($fullname) || empty($password) || empty($confirm_password)) {
    echo "<h1>❌ กรุณากรอกข้อมูลให้ครบทุกช่อง!</h1>";
    // ควรใช้ exit() หรือ header('Location: ...') เพื่อหยุดการทำงาน
    exit(); 
}

// 3.2. ตรวจสอบว่ารหัสผ่านตรงกันหรือไม่
if ($password !== $confirm_password) {
    echo "<h1>❌ รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน!</h1>";
    exit();
}

// --- ถ้าข้อมูลถูกต้องทั้งหมด ดำเนินการต่อไปนี้ ---

// 4. ตรวจสอบ Username ซ้ำ (ป้องกันการลงทะเบียนซ้ำ)
$sql_check = "SELECT username FROM customer WHERE username = ?";
$stmt_check = mysqli_prepare($con, $sql_check);
mysqli_stmt_bind_param($stmt_check, "s", $username);
mysqli_stmt_execute($stmt_check);
mysqli_stmt_store_result($stmt_check);

if (mysqli_stmt_num_rows($stmt_check) > 0) {
    echo "<h1>❌ ชื่อผู้ใช้งาน (Username) นี้ถูกใช้แล้ว!</h1>";
    mysqli_stmt_close($stmt_check);
    exit();
}
mysqli_stmt_close($stmt_check);

// 5. NEW SKILL (Hashing): เข้ารหัสรหัสผ่าน
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 6. NEW SKILL (Prepared Statements): บันทึกลงฐานข้อมูล
// คอลัมน์ที่ใช้: username, password, fullname, phone
$sql_insert = "INSERT INTO customer (username, password, fullname, phone) VALUES (?, ?, ?, ?)";
$stmt_insert = mysqli_prepare($con, $sql_insert);

// ผูกค่า (s = string 4 ตัว): username, hashed_password, fullname, phone
mysqli_stmt_bind_param($stmt_insert, "ssss", $username, $hashed_password, $fullname, $phone);

if (mysqli_stmt_execute($stmt_insert)) {
    echo "<h1>✅ สมัครสมาชิกสำเร็จ!</h1> 
          <p>ข้อมูลถูกบันทึกในตาราง customer บน phpMyAdmin แล้ว</p>
          <a href='login.html' class='btn btn-success'>ไปหน้าล็อกอิน</a>";
} else {
    echo "<h1>❌ เกิดข้อผิดพลาดในการบันทึกข้อมูล:</h1> " . mysqli_error($con);
}

mysqli_stmt_close($stmt_insert);
mysqli_close($con);
?>