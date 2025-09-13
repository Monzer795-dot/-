<?php
session_start();
require_once "db.php";

$number   = $_POST['employee_number'] ?? '';
$name     = $_POST['admin_name'] ?? '';
$password = $_POST['password'] ?? '';

$sql  = "SELECT * FROM admins WHERE employee_number = ? AND admin_name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $number, $name); 
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($row['Password'] === $password) {

        $_SESSION['admin'] = [
            'id'   => $row['id'] ,
            'name' => $row['admin_name'],
            'num'  => $row['employee_number']
        ];
        
        header("Location: قسم المسؤول.php");
        exit;
    } else {
        echo " كلمة المرور غير صحيحة";
    }
} else {
    echo " المسؤول غير موجود";
}
?>