<?php
session_start();
require_once "db.php";

$number   = $_POST['employees_number'] ?? '';
$name     = $_POST['supervisor_name'] ?? '';
$password = $_POST['password'] ?? '';
$sql  = "SELECT * FROM supervisors WHERE employees_number = ? AND supervisor_name = ?";
$stmt = $conn->prepare($sql);

$stmt->bind_param("ss", $number, $name); 
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    if ($row['Password'] === $password) {
        
        $_SESSION['supervisor'] = [
            'id'   => $row['id'],
            'name' => $row['supervisor_name'],
            'num'  => $row['employees_number']
        ];

        header("Location: قسم المراجعة.php");
        exit;
    } else {
        echo " كلمة المرور غير صحيحة";
    }
} else {
    echo " المشرف غير موجود";
}
?>