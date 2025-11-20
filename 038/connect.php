<?php
$con = mysqli_connect("localhost","root","","siwakorn");

// ตรวจสอบการเชื่อมต่อ (สำคัญมาก)
if (mysqli_connect_errno()) {
    die("❌ Error: การเชื่อมต่อฐานข้อมูลล้มเหลว: " . mysqli_connect_error());
}

// ตั้งค่า charset ให้เป็น UTF-8 (สำคัญสำหรับภาษาไทย)
mysqli_set_charset($con, "utf8");
?>