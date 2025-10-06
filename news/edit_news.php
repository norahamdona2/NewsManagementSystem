<?php include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$id = intval($_GET['id'] ?? 0);
$res = $conn->query("SELECT * FROM news WHERE id=$id");
$news = $res ? $res->fetch_assoc() : null;
include 'header.php'; ?>
<h2>تعديل الخبر</h2>
<?php if(!$news): ?>
  <div class="alert error">الخبر غير موجود.</div>
<?php else: ?>
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required>
  <textarea name="details"><?php echo htmlspecialchars($news['details']); ?></textarea>
  <?php if (!empty($news['image']) && file_exists('uploads/'.$news['image'])): ?>
    <p>الصورة الحالية:</p>
    <img class="thumb" src="<?php echo 'uploads/'.htmlspecialchars($news['image']); ?>" alt="">
  <?php endif; ?>
  <input type="file" name="image">
  <button type="submit" name="update">تحديث</button>
</form>
<?php
if (isset($_POST['update'])) {
  $title = $_POST['title']; $details = $_POST['details']; $img_sql = "";
  if (!empty($_FILES['image']['name'])) {
    $image = basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$image");
    $img_sql = ", image='$image'";
  }
  if ($conn->query("UPDATE news SET title='$title', details='$details' $img_sql WHERE id=$id"))
    echo "<div class='alert success'>تم التحديث بنجاح.</div>";
  else echo "<div class='alert error'>حدث خطأ أثناء التحديث.</div>";
}
endif;
include 'footer.php'; ?>
