<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8">
  <title>المستودع الرقمي</title>
  <link rel="stylesheet" href="تسجيل الدخول المشرف.css" />
</head>
<body>

  <header>
    <div class="header-text">
        <h1>المستودع الرقمي لكلية تقانة المعلومات</h1>
        <p>جامعة مروي للتكنولوجيا</p>
    </div>
    <!-- شعار الجامعة في الجهة المقابلة -->
    <img src="img/logo.png" alt="شعار الجامعة">
  </header>

  <nav>
    <a href="الصفحة الرئسية.php">الصفحة الرئيسية</a>
    <a href="#" class="open">تسجيل الدخول </a>
    <a href="قائمةاللفات.php">قائمة الملفات</a>
    <a href="https://e.merowe.edu.sd/">البوابة الإلكترونية</a>
    <a href="https://ar.wikipedia.org/wiki/%D8%AC%D8%A7%D9%85%D8%B9%D8%A9_%D9%85%D8%B1%D9%88%D9%8A_%D8%A7%D9%84%D8%AA%D9%83%D9%86%D9%88%D9%84%D9%88%D8%AC%D9%8A%D8%A9">من نحن</a>
  </nav>

  <div class="container">
    <div class="sidebar">
      <h3>نوع المستخدم</h3>
      <ul>
        <li><a href="تسجيل الدخول الطالب.php">الطالب</a></li>
        <li><a href="#"class="almoshref">المشرف</a></li>
        <li><a href="تسجيل الدخول المسؤول.php">المسؤول</a></li>
      </ul>
    </div>

    <div class="login-form">
      <h2>تسجيل الدخول للمستودع الرقمي</h2>
      <form action="المشرف login.php" method="POST">
    <label for="employees_number">الرقم المشرف</label>
    <input type="text" id="employees_number" name="employees_number" required>

    <label for="supervisor_name">اسم المشرف</label>
    <input type="text" id="supervisor_name" name="supervisor_name" required>

    <label for="password">كلمة المرور</label>
    <input type="password" id="password" name="password" required>

    <button type="submit">دخول</button>
    <a href="#">نسيت كلمة المرور؟</a>
</form>

    </div>
  </div>

</body>
</html>