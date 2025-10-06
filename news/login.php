<?php include 'db.php'; include 'header.php'; ?>
<h2>تسجيل الدخول</h2>
<form method="POST">
  <input type="email" name="email" placeholder="البريد الإلكتروني" required>
  <input type="password" name="password" placeholder="كلمة المرور" required>
  <button type="submit" name="login">دخول</button>
</form>
<p style='text-align:center;'>لا تملك حسابًا؟ <a class='btn' href='register.php'>تسجيل جديد</a></p>
<?php
if (isset($_POST['login'])) {
  $email = $_POST['email']; $password = $_POST['password'];
  $res = $conn->query("SELECT * FROM users WHERE email='$email'");
  if ($res && $res->num_rows > 0) {
    $user = $res->fetch_assoc();
    if (password_verify($password, $user['password'])) {
      $_SESSION['user_id'] = $user['id']; $_SESSION['name'] = $user['name'];
      header("Location: dashboard.php"); exit;
    } else echo "<div class='alert error'>كلمة المرور غير صحيحة.</div>";
  } else echo "<div class='alert error'>المستخدم غير موجود.</div>";
}
include 'footer.php'; ?>
