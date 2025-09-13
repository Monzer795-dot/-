<?php
session_start();
if (!isset($_SESSION['supervisor'])) {
    header("Location: login_form.html");
    exit;
}
echo "<h2>مرحباً " . htmlspecialchars($_SESSION['supervisor']['name']) . " (مشرف)</h2>";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>قسم مراجعة الملفات</title>
  <link rel="stylesheet" href="قسم المراجعة.css">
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
      <li><a href="https://ar.wikipedia.org/wiki/%D8%AC%D8%A7%D9%85%D8%B9%D8%A9_%D9%85%D8%B1%D9%88%D9%8A_%D8%A7%D9%84%D8%AA%D9%83%D9%86%D9%88%D9%84%D9%88%D8%AC%D9%8A%D8%A9">من نحن</a></li>
    </ul>
  </nav>

  <!-- المحتوى الرئيسي -->
  <div class="container">
    <h2>قسم مراجعة الملفات</h2>

    <table>
      <thead>
        <tr>
          <th>رقم الملف</th>
          <th>اسم الطالب</th>
          <th>اسم الملف</th>
          <th>تاريخ الملف</th>
          <th>وصف الملف</th>
          <th>فتح الملف</th>
        </tr>
      </thead>
      <tbody id="fileData"></tbody>
    </table>

    <div class="review-section">
  <label for="review-number">رقم الملف:</label>
  <input type="text" id="review-number" placeholder="أدخل رقم الملف هنا">

  <label for="note">ملاحظة المشرف:</label>
  <textarea id="note" rows="4" placeholder="أدخل ملاحظتك هنا"></textarea>

  <div class="action-buttons">
    <button style="background-color: #c0392b; color: white; border: none; padding: 12px 25px; border-radius: 6px; font-size: 16px;
    cursor: pointer;" class="delete-btn">حذف الملف</button>
    <button class="send-btn">إرسال الى المسؤول</button>
  </div>
</div>

<script>
  // جلب كل الملفات المخزنة في localStorage التي رفعها الطلاب.
const files = JSON.parse(localStorage.getItem("uploadedFiles")) || [];
// tableBody هو المكان الذي سيتم وضع صفوف الملفات فيه
const tableBody = document.getElementById("fileData");

// عرض الجدول عند تحميل الصفحة
function renderTable() {
  tableBody.innerHTML = "";
  files.forEach((file, index) => {
    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${index + 1}</td> <!-- إعادة الترقيم -->
      <td>${file.studentname}</td>
      <td>${file.filename}</td>
      <td>${file.date}</td>
      <td>${file.description}</td>
      <td><button onclick="openFile('${file.fileContent}')">فتح الملف</button></td>
    `;
    tableBody.appendChild(row);
  });
}
renderTable();

// فتح الملف
function openFile(content) {
  const win = window.open();
   win.document.write(`<iframe src="${content}" width="100%" height="100%"></iframe>`);
}

// حذف الملف مع إرسال الملاحظة (اختيارية)
document.querySelector(".delete-btn").addEventListener("click", () => {
  const reviewNumber = parseInt(document.getElementById("review-number").value);
  const noteField = document.getElementById("note");
  const note = noteField ? noteField.value.trim() : "";

  if (!reviewNumber) return alert("أدخل رقم الملف");

  // الرقم في الجدول يبدأ من 1، لذلك نحسب index = reviewNumber - 1
  const index = reviewNumber - 1;
  if (index < 0 || index >= files.length) return alert("رقم الملف غير موجود");

  // إرسال الملاحظة للطالب (إذا لم يكتب المشرف، نرسل رسالة افتراضية)
  let studentNotes = JSON.parse(localStorage.getItem("studentNotes")) || [];
  studentNotes.push({
    studentname: files[index].studentname,
    filename: files[index].filename,
    note: note !== "" ? note : "تم حذف الملف من قبل المشرف"
  });
  localStorage.setItem("studentNotes", JSON.stringify(studentNotes));

  // حذف الملف من القائمة
  files.splice(index, 1);
  localStorage.setItem("uploadedFiles", JSON.stringify(files));

  alert("✅ تم حذف الملف بنجاح");
  renderTable(); // إعادة الترقيم وعرض الجدول
});



// إرسال الملف إلى المسؤول وحذفه من المشرف
document.querySelector(".send-btn").addEventListener("click", () => {
  const reviewNumber = parseInt(document.getElementById("review-number").value);
  const note = document.getElementById("note") ? document.getElementById("note").value.trim() : "";

  if (!reviewNumber) return alert("أدخل رقم الملف للإرسال");
  const index = reviewNumber - 1;
  if (index < 0 || index >= files.length) return alert("رقم الملف غير موجود");

  // جلب الملفات المرسلة مسبقًا إلى المسؤول
  let managerFiles = JSON.parse(localStorage.getItem("managerFiles")) || [];

  // إضافة الملف المحدد مع الملاحظة
  const fileToSend = {
    ...files[index],
    supervisorNote: note !== "" ? note : "لا توجد ملاحظة"
  };
  managerFiles.push(fileToSend);
  localStorage.setItem("managerFiles", JSON.stringify(managerFiles));

  // حذف الملف من جدول المشرف
  files.splice(index, 1);
  localStorage.setItem("uploadedFiles", JSON.stringify(files));

  alert("✅ تم إرسال الملف إلى المسؤول بنجاح");
  renderTable(); // إعادة عرض جدول المشرف
});

</script>

</body>
</html>
