<?php
session_start();

// Check if the user is NOT logged in. If not, redirect them to the login page.
if (!isset($_SESSION["username"])
    || !isset($_SESSION["status"])
    || $_SESSION["status"] != "admin") {
    // 🚩 แก้ไขจาก "location: login.php" เป็น "location: ../login.php"
    header("location: ../login.php"); 
    exit();
}

// Get the logged-in username for display
$username = $_SESSION["username"];
?>