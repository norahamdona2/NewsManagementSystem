<?php include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'header.php'; ?>
<h2>إضافة خبر جديد</h2>
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="title" placeholder="عنوان الخبر" required>
  <select name="category_id" required>
    <option value="">اختر فئة</option>
    <?php
    $cats = $conn->query("SELECT * FROM categories");
    while ($c = $cats->fetch_assoc())
      echo "<option value='{$c['id']}'>".htmlspecialchars($c['name'])."</option>";
    ?>
  </select>
  <textarea name="details" placeholder="تفاصيل الخبر"></textarea>
  <input type="file" name="image">
  <button type="submit" name="save">حفظ</button>
</form>
<?php
if (isset($_POST['save'])) {
  $title=$_POST['title']; $cat=$_POST['category_id']; $details=$_POST['details'];
  $img="";
  if (!empty($_FILES['image']['name'])) {
    $img = basename($_FILES['image']['name']);
    @mkdir("uploads");
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$img");
  }
  if ($conn->query("INSERT INTO news(title,category_id,details,image,user_id) VALUES('$title','$cat','$details','$img','{$_SESSION['user_id']}')"))
    echo "<div class='alert success'>تمت إضافة الخبر بنجاح.</div>";
  else echo "<div class='alert error'>حدث خطأ أثناء الإضافة.</div>";
}
include 'footer.php'; ?>
