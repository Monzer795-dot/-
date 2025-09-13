<?php
$servername = "localhost";  
$username   = "root";       
$password   = "";           
$dbname     = "university_system"; // اسم قاعدة البيانات
// الاتصال بقاعدة البيانات
$conn = new mysqli($servername, $username, $password, $dbname);

// فحص الاتصال
if ($conn->connect_error) {
    die("فشل الاتصال: " . $conn->connect_error);
}
?>
