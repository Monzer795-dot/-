<?php
require_once "db.php"; // الاتصال بقاعدة البيانات

// الحصول على كلمة البحث إذا تم إرسالها
$search = "";
if (isset($_GET['search'])) {
    $search = trim($_GET['search']);
}

// الاستعلام مع البحث للملفات الموجودة على السيرفر
if ($search !== "") {
    $stmt = $conn->prepare("SELECT * FROM files WHERE filename LIKE ? OR studentname LIKE ? OR description LIKE ? ORDER BY id DESC");
    $like = "%".$search."%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM files ORDER BY id DESC");
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="ar" dir="ltr">
<head>
  <meta charset="UTF-8">
  <title>المستودع الرقمي - كلية تقانة المعلومات</title>
  <link rel="stylesheet" href="قائمة الملفات.css">
</head>
<body>

  <!-- Header -->
  <div class="top-bar">
    <img src="img/logo.png" alt="شعار الجامعة">
    <div class="title">
        <h1>المستودع الرقمي لكلية تقانة المعلومات</h1>
        <p>جامعة مروي التكنولوجيا</p>
    </div>
  </div>

  <!-- Navigation -->
  <nav>
    <a href="https://ar.wikipedia.org/wiki/جامعة_مروي_التكنولوجية">من نحن</a>
    <a href="https://e.merowe.edu.sd/">البوابة الإلكترونية</a>
    <a href="#" class="gaema">قائمة الملفات</a>
    <a href="تسجيل الدخول الطالب.php">تسجيل الدخول</a>
    <a href="الصفحة الرئسية.php">الصفحة الرئيسية</a>
  </nav>

  <!-- Search -->
  <div class="search-section">
    <form method="get">
      <input type="text" name="search" placeholder="ابحث عن ملف أو طالب..." value="<?php echo htmlspecialchars($search); ?>">
      <button type="submit">بحث</button>
    </form>
  </div>

  <!-- File List -->
  <div class="file-list">
<?php
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $filePath = 'monzer/' . urlencode($row['Filename'] ?? ''); 
        echo '<div class="file-item">
                <div class="file-info">
                  <strong>'.htmlspecialchars($row['Filename'] ?? '').'</strong>
                  <p>تاريخ النشر: '.htmlspecialchars($row['Date'] ?? '').'</p>
                  <p>الطالب: '.htmlspecialchars($row['studentname'] ?? '').'</p>
                  <p>الوصف: '.htmlspecialchars($row['description'] ?? '').'</p>
                </div>
                <div class="file-actions">
                  <button class="download-btn" data-path="'.$filePath.'">تحميل</button>
                  <button class="view-btn" data-path="'.$filePath.'">عرض</button>
                </div>
              </div>';
    }
}
?>
  </div>

<script>
// أزرار التحميل
document.querySelectorAll('.download-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const path = btn.getAttribute('data-path');
        const link = document.createElement('a');
        link.href = path;
        link.download = '';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    });
});

// أزرار العرض
document.querySelectorAll('.view-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const path = btn.getAttribute('data-path');
        const extension = path.split('.').pop().toLowerCase();
        const win = window.open();
        let content = '';

        // الملفات المدعومة مباشرة
        const iframeSupported = ['pdf', 'jpg', 'jpeg', 'png', 'gif', 'txt', 'html'];

        // ملفات Office عبر Google Docs Viewer
        const officeSupported = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

        if (iframeSupported.includes(extension)) {
            content = `<iframe src="${path}" width="100%" height="100%" style="border:none;"></iframe>`;
        } else if (officeSupported.includes(extension)) {
            const fullUrl = window.location.origin + '/' + path;
            content = `<iframe src="https://docs.google.com/gview?url=${fullUrl}&embedded=true" width="100%" height="100%" style="border:none;"></iframe>`;
        } else {
            content = `<p style="padding:20px; font-size:16px;">
                        لا يمكن عرض هذا النوع من الملفات مباشرة. <br>
                        يمكنك تحميل الملف من الرابط أدناه:
                       </p>
                       <a href="${path}" download>
                          <button style="padding:10px 20px; font-size:16px;">تحميل الملف</button>
                       </a>`;
        }

        win.document.write(`
            <html>
            <head><title>عرض الملف</title></head>
            <body style="margin:0">
                ${content}
            </body>
            </html>
        `);
    });
});
</script>

</body>
</html>
