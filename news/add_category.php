<?php include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'header.php'; ?>
<h2>إضافة فئة جديدة</h2>
<form method="POST">
  <input type="text" name="name" placeholder="اسم الفئة" required>
  <button type="submit" name="save">حفظ</button>
</form>
<?php
if (isset($_POST['save'])) {
  $name = $_POST['name'];
  if ($conn->query("INSERT INTO categories (name) VALUES ('$name')"))
    echo "<div class='alert success'>تمت الإضافة بنجاح.</div>";
  else echo "<div class='alert error'>حدث خطأ.</div>";
}
include 'footer.php'; ?>
