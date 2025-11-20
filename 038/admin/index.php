<?php
session_start();

// ตรวจสอบสิทธิ์การเข้าถึง (Admin only)
if (!isset($_SESSION["username"])
    || !isset($_SESSION["status"])
    || $_SESSION["status"] != "admin") {
    // Redirect to login page (Note: path might need adjusting if this file is deep inside 'admin' folder)
    header("location: ../login.php"); 
    exit();
}

$username = $_SESSION["username"];

// =================================================================================================
// ⭐⭐⭐ ส่วนที่คุณต้องแก้ไข/ปรับปรุงเอง ⭐⭐⭐
// 1. ข้อมูลการเชื่อมต่อฐานข้อมูล
$servername = "localhost"; // หรือ IP Address ของ DB Server
$db_username = "root";     // ชื่อผู้ใช้ DB
$db_password = "";         // รหัสผ่าน DB
$dbname = "siwakorn";      // ชื่อฐานข้อมูลตามรูปที่คุณส่งมา (siwakorn)

// 2. เชื่อมต่อฐานข้อมูล
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Query ข้อมูลจากตาราง users
// เราเลือกเฉพาะ field ที่ต้องการแสดงผล
$sql = "SELECT id, username, fullname, phone, status FROM users ORDER BY id ASC";
$result = $conn->query($sql);

// =================================================================================================
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin: User Table</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        .table-responsive {
            max-width: 100%;
            overflow-x: auto;
        }
        .table thead th {
            background-color: #343a40;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }
        .status-admin {
            font-weight: bold;
            color: #ffc107; /* Yellow/Warning */
        }
    </style>
</head>
<body>

<!-- Navbar (Dark Theme) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Admin Panel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- เมนูหลัก -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <!-- Dropdown สำหรับ "จัดการข้อมูล / ดูตาราง" -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle active" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        จัดการข้อมูล (View Tables)
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item active" href="#">Users Table</a></li>
                        <li><a class="dropdown-item" href="#">Products Table</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="#">Orders Table</a></li>
                    </ul>
                </li>
            </ul>
            
            <!-- ข้อมูลผู้ใช้และ Logout -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <span class="nav-link text-white-50">Logged in as: **<?php echo htmlspecialchars($username); ?>**</span>
                </li>
                <li class="nav-item">
                    <a class="nav-link btn btn-outline-light ms-2" href="../logout.php">Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content Area: User Table -->
<div class="container mt-4">
    <h2 class="mb-4 text-primary">👥 ตารางข้อมูลผู้ใช้งาน (Users Table)</h2>
    
    <div class="table-responsive shadow-lg rounded-3">
        <table class="table table-hover table-striped">
            <thead>
                <tr>
                    <th scope="col">#ID</th>
                    <th scope="col">Username</th>
                    <th scope="col">Full Name</th>
                    <th scope="col">Phone</th>
                    <th scope="col">Status</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // ตรวจสอบว่ามีข้อมูลหรือไม่
                if ($result->num_rows > 0) {
                    // วนลูปแสดงข้อมูลแต่ละแถว
                    while($row = $result->fetch_assoc()) {
                        $statusClass = ($row["status"] == 'admin') ? 'status-admin' : '';
                        echo "<tr>";
                        echo "<th scope='row'>" . htmlspecialchars($row["id"]) . "</th>";
                        echo "<td>" . htmlspecialchars($row["username"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["fullname"]) . "</td>";
                        echo "<td>" . htmlspecialchars($row["phone"]) . "</td>";
                        echo "<td class='$statusClass'>" . htmlspecialchars($row["status"]) . "</td>";
                        echo "<td>";
                        echo "<button class='btn btn-sm btn-info me-2'>Edit</button>";
                        echo "<button class='btn btn-sm btn-danger'>Delete</button>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center text-muted'>❌ ไม่พบข้อมูลผู้ใช้งานในระบบ</td></tr>";
                }
                
                // ปิดการเชื่อมต่อ
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>
    
    <a href="index.php" class="btn btn-secondary mt-3">← Back to Dashboard</a>
</div>

<!-- Bootstrap JS Bundle (จำเป็นสำหรับ Dropdown และ Toggler) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>