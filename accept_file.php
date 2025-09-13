<?php
session_start();
if (!isset($_SESSION['admin'])) {
    echo "غير مصرح لك بالوصول!";
    exit;
}

require_once "db.php";

$data = json_decode(file_get_contents("php://input"), true);

if ($data) {
    $studentname = $data['studentname'];
    $filename = $data['filename'];
    $date = $data['date'];
    $description = $data['description'];
    $supervisorNote = $data['supervisorNote'] ?? '';

    $stmt = $conn->prepare("INSERT INTO files (studentname, filename, date, description, supervisorNote) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $studentname, $filename, $date, $description, $supervisorNote);

    if ($stmt->execute()) {
        // إضافة رسالة للطالب باستخدام Session
        $_SESSION['student_message'][$studentname] = "✅ تم قبول ملفك بنجاح";
        
        echo "تم قبول الملف بنجاح!";
    } else {
        echo "حدث خطأ أثناء الحفظ: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "لا توجد بيانات لإرسالها!";
}
?>
