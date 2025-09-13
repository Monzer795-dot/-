<?php
session_start();

// التأكد أن الطالب سجل دخول
if (!isset($_SESSION['student'])) {
    header("Location: login_form.html");
    exit;
}

$studentName = $_SESSION['student']['name'];
?>

<!DOCTYPE html>
<html lang="ar" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>رفع الملفات - المستودع الرقمي</title>
  <link rel="stylesheet" href="رفع الملفات.css">
  <style>
    .message {
    background: #e6ffe6;
    color: #006600;
    border: 1px solid #00aa00;
    padding: 10px;
    margin: 15px 0;
    border-radius: 5px;
    font-weight: bold;
    width: 300px;
  }
  </style>
</head>
<body>

<h2>مرحباً <?php echo htmlspecialchars($studentName); ?></h2>

<?php
// عرض رسالة القبول إذا موجودة
if (isset($_SESSION['student_message'][$studentName])) {
    echo "<div class='message'>" . $_SESSION['student_message'][$studentName] . "</div>";
    unset($_SESSION['student_message'][$studentName]); // مسح الرسالة بعد العرض
}
?>

<!-- Header -->
<div class="top-bar">
  <img src="img/logo.png" alt="شعار الجامعة">
  <div class="title">
    <h1>المستودع الرقمي لكلية تقانة المعلومات</h1>
    <p><b>جامعة مرويرالتكنولوجيا</b></p>
  </div>
</div>

<!-- Navigation -->
<nav>
  <a href="https://ar.wikipedia.org/wiki/%D8%AC%D8%A7%D9%85%D8%B9%D8%A9_%D9%85%D8%B1%D9%88%D9%8A_%D8%A7%D9%84%D8%AA%D9%83%D9%86%D9%88%D9%84%D9%88%D8%AC%D9%8A%D8%A9">من نحن</a>
  <a href="https://e.merowe.edu.sd/">البوابة الإلكترونية</a>
  <a href="قائمةاللفات.php">قائمة الملفات</a>
  <a href="الصفحة الرئسية.php">الصفحة الرئيسية</a>
</nav>

<!-- Upload Form -->
<div class="upload-section">
  <h2>رفع الملفات إلى المستودع الرقمي</h2>
  <form id="uploadForm" onsubmit="return false;">
    <div class="form-group">
      <label for="file">ملف</label>
      <input type="file" id="file" name="file" required>
    </div>
    <div class="form-group">
      <label for="filename">اسم الملف</label>
      <input type="text" id="filename" name="filename" required>
    </div>
    <div class="form-group">
      <label for="studentname">اسم الطالب</label>
      <input type="text" id="studentname" name="studentname" value="<?php echo htmlspecialchars($studentName); ?>" readonly>
    </div>
    <div class="form-group">
      <label for="description">وصف الملف</label>
      <textarea id="description" name="description" rows="2" required></textarea>
    </div>
    <div class="form-group">
      <label for="date">تاريخ رفع الملف</label>
      <input type="date" id="date" name="date" required>
    </div>
    <button type="button" class="upload-btn" onclick="saveFile()">رفع</button>
  </form>
</div>

<script>
function saveFile() {
  const fileInput = document.getElementById("file").files[0];
  const filename = document.getElementById("filename").value;
  const studentname = document.getElementById("studentname").value;
  const description = document.getElementById("description").value;
  const date = document.getElementById("date").value;

  if (!fileInput) return alert("اختر ملف أولاً");

  const reader = new FileReader();
  reader.onload = function(event) {
    const fileData = event.target.result; 
    let files = JSON.parse(localStorage.getItem("uploadedFiles")) || [];

    const newId = files.length > 0 ? files[files.length - 1].id + 1 : 1;

    files.push({
      id: newId,
      filename,
      studentname,
      description,
      date,
      fileContent: fileData,
      fileType: fileInput.type
    });

    localStorage.setItem("uploadedFiles", JSON.stringify(files));

    alert("✅ تم إرسال الملف إلى المشرف بنجاح");
    document.getElementById("uploadForm").reset();
  };
  reader.readAsDataURL(fileInput);
}
</script>

</body>
</html>
