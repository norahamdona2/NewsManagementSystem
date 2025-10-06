<?php include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
$id = $_GET['id'];
$res = $conn->query("SELECT * FROM news WHERE id=$id");
$news = $res->fetch_assoc();
include 'header.php'; ?>
<h2>تعديل الخبر</h2>
<form method="POST" enctype="multipart/form-data">
  <input type="text" name="title" value="<?php echo htmlspecialchars($news['title']); ?>" required>
  <textarea name="details"><?php echo htmlspecialchars($news['details']); ?></textarea>
  <?php if ($news['image']): ?><img class='thumb' src='uploads/<?php echo $news['image']; ?>'><?php endif; ?>
  <input type="file" name="image">
  <button type="submit" name="update">تحديث</button>
</form>
<?php
if(isset($_POST['update'])) {
  $title=$_POST['title'];$details=$_POST['details'];$img_sql="";
  if(!empty($_FILES['image']['name'])){
    $img=basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'],"uploads/$img");
    $img_sql=", image='$img'";
  }
  $conn->query("UPDATE news SET title='$title',details='$details'$img_sql WHERE id=$id");
  echo "<div class='alert success'>تم التحديث بنجاح.</div>";
}
include 'footer.php'; ?>