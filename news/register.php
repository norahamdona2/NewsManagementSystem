<?php include 'db.php'; include 'header.php'; ?>
<h2>تسجيل حساب جديد</h2>
<form method="POST">
  <input type="text" name="name" placeholder="الاسم الكامل" required>
  <input type="email" name="email" placeholder="البريد الإلكتروني" required>
  <input type="password" name="password" placeholder="كلمة المرور" required>
  <button type="submit" name="register">تسجيل</button>
</form>
<p style='text-align:center;'>لديك حساب؟ <a class='btn' href='login.php'>تسجيل الدخول</a></p>
<?php
if (isset($_POST['register'])) {
  $name = $_POST['name']; $email = $_POST['email'];
  $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);
  if ($conn->query("INSERT INTO users (name,email,password) VALUES ('$name','$email','$pass')"))
    echo "<div class='alert success'>تم التسجيل بنجاح. يمكنك الآن تسجيل الدخول.</div>";
  else echo "<div class='alert error'>حدث خطأ أثناء التسجيل.</div>";
}
include 'footer.php'; ?>
