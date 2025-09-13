<?php
// بداء الجلسة
session_start();
require_once "db.php";

// استلام البيانات من الفورم
$student_number = $_POST['student_number'] ?? '';
$student_name   = $_POST['student_name'] ?? '';
$password       = $_POST['password'] ?? '';

// التحقق من وجود الطالب في قاعدة البيانات
$sql  = "SELECT * FROM students WHERE student_number = ? AND student_name = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $student_number, $student_name);
$stmt->execute();
$result = $stmt->get_result();
// التاكد من كلمة المرور
if ($row = $result->fetch_assoc()) {
    if ($row['Password'] === $password) {
        // حفظ بيانات الطالب
        $_SESSION['student'] = [
            'id'   => $row['id'],
            'name' => $row['student_name'],
            'num'  => $row['student_number']
        ];

        // التوجيه لصفحة أخرى
        header("Location: رفع الملفات.php");
        exit;
    } else {
        echo " كلمة المرور غير صحيحة";
    }
} else {
    echo " الطالب غير موجود";
}
?>
