<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มสมัครสมาชิก</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    
    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .register-container {
            max-width: 450px;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }
    </style>
</head>
<body>

    <div class="register-container">
        <h2 class="text-center mb-4 text-primary">ลงทะเบียนผู้ใช้งาน</h2>
        
        <form action="register_save.php" method="POST">
            
            <div class="mb-3">
                <label for="username" class="form-label">ชื่อผู้ใช้งาน (Username):</label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>
            
            <div class="mb-3">
                <label for="phone" class="form-label">เบอร์โทรศัพท์ (Phone):</label>
                <input type="text" class="form-control" id="phone" name="phone" required>
            </div>
            
            <div class="mb-3">
                <label for="fullname" class="form-label">ชื่อ-สกุล (Full Name):</label>
                <input type="text" class="form-control" id="fullname" name="fullname" required>
            </div>
            
            <div class="mb-3">
                <label for="password" class="form-label">รหัสผ่าน (Password):</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            
            <div class="mb-4">
                <label for="confirm_password" class="form-label">ยืนยันรหัสผ่าน:</label>
                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
            </div>
            
            <button type="submit" class="btn btn-primary w-100 mb-3">
                ลงทะเบียน
            </button>
            <div class="text-center">
                <a href="login.php" class="text-decoration-none">กลับไปหน้าเข้าสู่ระบบ</a>
            </div>
            
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>