<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_admin.html");
    exit;
}
echo "<h2>مرحباً " . htmlspecialchars($_SESSION['admin']['name']) . " (مسؤول)</h2>";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>قسم المسؤول</title>
  <link rel="stylesheet" href="قسم المسؤول.css">
</head>
<body>

  <!-- رأس الصفحة -->
  <header>
    <div class="logo">
      <h1>المستودع الرقمي لكلية تقانة المعلومات
        <br>
        جامعة مروي للتكنولوجيا
      </h1>
      <img src="img/logo.png" alt="شعار الجامعة">
    </div>
  </header>

  <!-- شريط التنقل -->
  <nav>
    <ul>
      <li><a href="الصفحة الرئسية.php">الصفحة الرئيسية</a></li>
      <li><a href="قائمةاللفات.php">قائمة الملفات</a></li>
      <li><a href="https://e.merowe.edu.sd/">البوابة الإلكترونية</a></li>
      <li><a href="https://ar.wikipedia.org/wiki/جامعة_مروي_التكنولوجية">من نحن</a></li>
    </ul>
  </nav>

  <div class="container">
    <h2>قسم المسؤول</h2>

    <table>
      <thead>
        <tr>
          <th>رقم المراجعة</th>
          <th>اسم الطالب</th>
          <th>اسم الملف</th>
          <th>تاريخ الملف</th>
          <th>وصف الملف</th>
          <th>ملاحظة المشرف</th>
        </tr>
      </thead>
      <tbody id="managerTable"></tbody>
    </table>

    <div class="table-buttons">
      <label for="fileNumber">أدخل رقم الملف:</label>
      <input type="number" id="fileNumber" min="1" placeholder="رقم الملف">
      <button id="acceptFile">قبول الملف</button>
      <button id="deleteFile">حذف الملف</button>
    </div>
  </div>

<script>
// جلب الملفات من localStorage
let managerFiles = JSON.parse(localStorage.getItem("managerFiles")) || [];
const tableBody = document.getElementById("managerTable");

// عرض الملفات في الجدول
function renderManagerTable() {
  tableBody.innerHTML = "";
  managerFiles.forEach((file, index) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${index + 1}</td>
      <td>${file.studentname}</td>
      <td>${file.filename}</td>
      <td>${file.date}</td>
      <td>${file.description}</td>
      <td>${file.supervisorNote || "لا توجد ملاحظة"}</td>
    `;
    tableBody.appendChild(row);
  });
}

renderManagerTable();

const fileNumberInput = document.getElementById("fileNumber");
const acceptBtn = document.getElementById("acceptFile");
const deleteBtn = document.getElementById("deleteFile");

// زر قبول الملف
acceptBtn.addEventListener("click", () => {
  const fileIndex = parseInt(fileNumberInput.value) - 1;
  if (fileIndex >= 0 && fileIndex < managerFiles.length) {
    const selectedFile = managerFiles[fileIndex];

    fetch("accept_file.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify(selectedFile)
    })
    .then(response => response.text())
    .then(data => {
      alert(data); // رسالة نجاح
      // حذف الملف من localStorage والجدول بعد قبوله
      managerFiles.splice(fileIndex, 1);
      localStorage.setItem("managerFiles", JSON.stringify(managerFiles));
      renderManagerTable();
    })
    .catch(err => console.error(err));
  } else {
    alert("رقم الملف غير صالح!");
  }
});

// زر حذف الملف فقط من الصفحة
deleteBtn.addEventListener("click", () => {
  const fileIndex = parseInt(fileNumberInput.value) - 1;
  if (fileIndex >= 0 && fileIndex < managerFiles.length) {
    if (confirm("هل أنت متأكد من حذف هذا الملف؟")) {
      managerFiles.splice(fileIndex, 1);
      localStorage.setItem("managerFiles", JSON.stringify(managerFiles));
      renderManagerTable();
      alert("تم حذف الملف بنجاح!");
    }
  } else {
    alert("رقم الملف غير صالح!");
  }
});
</script>

</body>
</html>
