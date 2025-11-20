<?php
// ไฟล์นี้ต้อง include('connect.php')
include('connect.php'); 

// ตรวจสอบการเชื่อมต่อ
if (mysqli_connect_errno()) {
    die("❌ Error: การเชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}
mysqli_set_charset($con, "utf8");

// 1. รับค่าทั้งหมด
$username = $_POST['username'] ?? '';
$phone = $_POST['phone'] ?? '';
$fullname = $_POST['fullname'] ?? ''; 
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

// 2. ตรวจสอบข้อมูล
if (empty($username) || empty($phone) || empty($fullname) || empty($password) || empty($confirm_password)) {
    echo "<h1>❌ กรุณากรอกข้อมูลให้ครบทุกช่อง!</h1>";
    exit(); 
}
if ($password !== $confirm_password) {
    echo "<h1>❌ รหัสผ่านและยืนยันรหัสผ่านไม่ตรงกัน!</h1>";
    exit();
}

// 3. ตรวจสอบ Username ซ้ำ (ป้องกันการลงทะเบียนซ้ำ)
$sql_check = "SELECT username FROM users WHERE username = ?";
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

// 4. Hashing รหัสผ่าน
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 5. บันทึกลงฐานข้อมูลด้วย Prepared Statements
$sql_insert = "INSERT INTO users (username, password, fullname, phone) VALUES (?, ?, ?, ?)";
$stmt_insert = mysqli_prepare($con, $sql_insert);
mysqli_stmt_bind_param($stmt_insert, "ssss", $username, $hashed_password, $fullname, $phone);

if (mysqli_stmt_execute($stmt_insert)) {
    // แก้ไขลิงก์ตรงนี้
    echo "<h1>✅ สมัครสมาชิกสำเร็จ!</h1> 
          <p>ข้อมูลถูกบันทึกในตาราง users บน phpMyAdmin แล้ว</p>
          <a href='login.php' class='btn btn-success'>ไปหน้าล็อกอิน</a>"; // 👈 แก้ไขเป็น login.php
} else {
    echo "<h1>❌ เกิดข้อผิดพลาดในการบันทึกข้อมูล:</h1> " . mysqli_error($con);
}

mysqli_stmt_close($stmt_insert);
mysqli_close($con);
?>