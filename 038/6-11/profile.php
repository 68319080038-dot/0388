<?php
// ต้องวาง session_start(); ไว้ บรรทัดบนสุด
session_start();

// ใช้ if-else (ตรวจสอบสิทธิ์)

if (!isset($_SESSION['cus_id'])) {
    // ถ้ายังไม่ได้ล็อกอิน (ไม่มี session 'cus_id')
    echo "<h1>❌ กรุณาล็อกอินเข้าสู่ระบบก่อนครับ</h1>";
    echo "<p><a href='login.html'>👉 ไปหน้าล็อกอิน</a></p>"; 
    exit();
}

// ถ้าโค้ดวิ่งมาถึงตรงนี้ได้ แสดงว่าล็อกอินแล้ว

// **แนะนำให้ใช้ Bootstrap เพื่อความสวยงาม**
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>หน้าส่วนตัว</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 600px; margin-top: 50px; padding: 30px; border-radius: 8px; box-shadow: 0 0 20px rgba(0, 0, 0, 0.1); background-color: #fff; }
    </style>
</head>
<body>
    <div class="container">
        <h1 class="text-success mb-3">✅ เข้าสู่ระบบสำเร็จ!</h1>
        <h2 class="mb-4">สวัสดีคุณ, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h2>
        
        <p class="fs-5">
            **username** ของคุณ: <span class="badge bg-secondary"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
        </p>
        <p class="text-muted">รหัสลูกค้า (Session ID): <?php echo htmlspecialchars($_SESSION['cus_id']); ?></p>
        
        <hr class="my-4">
        
        <a href="logout.php" class="btn btn-danger btn-lg w-100">
            <i class="bi bi-box-arrow-right"></i> ออกจากระบบ
        </a>
    </div>
</body>
</html>