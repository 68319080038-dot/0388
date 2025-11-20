<?php
// ต้องวาง session_start() ไว้บรรทัดแรก
session_start();

// ดึงการเชื่อมต่อฐานข้อมูล
// ต้องแน่ใจว่าไฟล์ connect.php มีการตั้งค่าการเชื่อมต่อ $con ที่ถูกต้อง
include('connect.php'); 

// รับค่าจากฟอร์ม login (ใช้ ?? '' เพื่อรับรองว่าตัวแปรมีค่าเสมอ)
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// ตรวจสอบการเชื่อมต่อ (สำคัญ: หาก connect.php สั้น ควรตรวจสอบในนี้)
if (!isset($con) || !$con) { // ตรวจสอบว่าตัวแปร $con ถูกกำหนดและเชื่อมต่อสำเร็จหรือไม่
    die("❌ Error: การเชื่อมต่อฐานข้อมูลล้มเหลว หรือตัวแปร \$con ไม่ได้ถูกกำหนดใน connect.php");
}

// 1. Prepared Statements: ค้นหาด้วย username
// ดึงคอลัมน์ status มาด้วยเพื่อใช้ในการตรวจสอบสิทธิ์
$sql = "SELECT id, username, fullname, password, status FROM users WHERE username = ?";
$stmt = mysqli_prepare($con, $sql);

if (!$stmt) {
    die("Query preparation failed: " . mysqli_error($con));
}

mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

// 2. ตรวจสอบและเปรียบเทียบรหัสผ่าน
if ($row = mysqli_fetch_assoc($result)) {
    // -- พบผู้ใช้ (ด้วย username) --
    
    if (password_verify($password, $row['password'])) {
        // ** รหัสผ่านถูกต้อง!! **
        
        // เก็บข้อมูลผู้ใช้ลง Session (ใช้ $row['id'] แทน $row['cus_id'] ตาม SQL ที่คุณกำหนด)
        $_SESSION['id'] = $row['id'];
        $_SESSION['fullname'] = $row['fullname'];
        $_SESSION['username'] = $row['username']; 
        $_SESSION['status'] = $row['status']; // เก็บ status
        
        mysqli_stmt_close($stmt);
        mysqli_close($con);
        
        // =======================================================
        // ✅ การแยก ADMIN และ USER ที่ถูกต้อง
        // =======================================================
        if($row['status'] == 'admin'){
            // แอดมิน: ไปที่หน้า Admin Dashboard
            header('Location: admin/index.php');
        } else {
            // ผู้ใช้งานทั่วไป: ไปที่หน้า User Index หรือ Profile (ตามที่คุณต้องการ)
            header('Location: profile.php'); 
        }
        exit(); // สั่งจบการทำงานหลังจาก Redirect
        
    } else {
        // ❌ รหัสผ่านผิด (แต่พบ username)
        
        // =======================================================
        // 🛠️ DEBUG OUTPUT WHEN LOGIN FAILS 🛠️
        // =======================================================
        mysqli_stmt_close($stmt);
        mysqli_close($con);
        
        echo "<h1>❌ ล็อกอินล้มเหลว: รหัสผ่านไม่ถูกต้อง</h1>";
        echo "<hr>";
        echo "<p><strong>Username ที่พบ:</strong> " . htmlspecialchars($username) . "</p>";
        echo "<p><strong>รหัสผ่านที่ผู้ใช้กรอก (Plain Text):</strong> <code>" . htmlspecialchars($password) . "</code></p>";
        echo "<p><strong>Hashed Password ที่ดึงมาจาก DB:</strong> <code>" . htmlspecialchars($row['password']) . "</code></p>";
        
        if (strlen($row['password']) < 30) {
            echo "<h3 style='color:red;'>🚨 คำเตือน: Hash Password สั้นเกินไป! ปัญหาน่าจะเกิดจากบัญชีนี้ไม่ได้ถูก Hash อย่างถูกต้อง (เป็นรหัสผ่านเก่าหรือ Plain Text)</h3>";
        }

        echo "<a href='login.php'>ลองอีกครั้ง</a>";
        exit();
    }

} else {
    // ไม่พบ username นี้ในระบบ
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    echo "<script>alert('ไม่พบชื่อผู้ใช้งานนี้ในระบบ'); window.history.back();</script>";
    exit();
}
?>