<?php
// ต้องวาง session_start(); ไว้ บรรทัดบนสุด
session_start();

// ตรวจสอบสิทธิ์: หากไม่มี session 'id' ให้บังคับไปหน้าล็อกอิน
if (!isset($_SESSION['id'])) {
    echo "<h1>❌ กรุณาล็อกอินเข้าสู่ระบบก่อนครับ</h1>";
    echo "<p><a href='login.php'>👉 ไปหน้าล็อกอิน</a></p>";
    exit();
}

// ⭐ แก้ไข: ดึงชื่อผู้ใช้หรือกำหนดค่าเริ่มต้น (fallback) หาก session['fullname'] ไม่ถูกตั้งค่า
$loggedInName = $_SESSION['fullname'] ?? 'ผู้ใช้งาน';
$loggedInStatus = $_SESSION['status'] ?? 'User';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าส่วนตัว</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .container {
            max-width: 600px;
            margin-top: 80px; /* เพิ่มระยะห่างเพราะมี Navbar fixed-top */
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
        /* ⭐ Custom style: ทำให้ชื่อผู้ใช้โดดเด่นขึ้นใน navbar dark ⭐ */
        .user-name-display {
            font-weight: bold;
            color: #ffffff !important; 
            padding-right: 0.5rem; 
        }
    </style>
</head>
<body>
    <!-- ✅ Navbar (Fixed Top) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">🌐 MyWebsite</a>
            
            <!-- Toggler Button สำหรับโหมดมือถือ -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- ลิงก์เมนูหลัก (ซ้าย) -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="profile.php">หน้าส่วนตัว</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="home.php">หน้าแรก</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">ติดต่อเรา</a>
                    </li>
                    
                    <!-- ลิงก์สำหรับ Admin Dashboard (แสดงเมื่อ status เป็น 'admin' เท่านั้น) -->
                    <?php if (isset($loggedInStatus) && $loggedInStatus == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link text-warning" href="admin/index.php">
                                🛠️ จัดการระบบ (Admin)
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                
                <!-- ⭐ ส่วนแสดงชื่อผู้ใช้งานและปุ่ม Logout (ขวา) ⭐ -->
                <ul class="navbar-nav">
                    <!-- 1. ชื่อผู้ล็อกอิน (อยู่บน) -->
                    <li class="nav-item d-flex align-items-center"> 
                        <span class="navbar-text user-name-display">
                            👋 สวัสดี, **<?php echo htmlspecialchars($loggedInName); ?>**
                        </span>
                    </li>
                    <!-- 2. ปุ่มออกจากระบบ (อยู่ล่าง) -->
                    <li class="nav-item">
                        <a href="login.php" class="btn btn-outline-light btn-sm ms-2">ออกจากระบบ</a>
                    </li>
                </ul>
                <!-- ⭐ สิ้นสุดส่วนแสดงชื่อผู้ใช้งาน ⭐ -->
            </div>
        </div>
    </nav>

    <!-- เนื้อหาส่วนตัว -->
    <div class="container text-center">
        <h2 class="mb-4 text-primary">ข้อมูลส่วนตัวของคุณ</h2>
        <div class="card p-4">
            <p class="lead">ยินดีต้อนรับเข้าสู่ระบบ, **<?php echo htmlspecialchars($loggedInName); ?>**!</p>
            <hr>
            <!-- แสดงข้อมูลที่ดึงมาจาก Session เพื่อยืนยันว่าตัวแปรถูกตั้งค่า -->
            <p><strong>ID ระบบ:</strong> <?php echo htmlspecialchars($_SESSION['id'] ?? 'N/A'); ?></p>
            <p><strong>สถานะ:</strong> <?php echo htmlspecialchars($loggedInStatus); ?></p>
            <p class="mt-3 text-muted">คุณสามารถจัดการข้อมูลส่วนตัวและตั้งค่าได้ที่หน้านี้</p>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>