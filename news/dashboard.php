<?php
include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'header.php';
?>
<h1>لوحة التحكم</h1>
<div class="links">
  <a class="btn" href="add_category.php">إضافة فئة</a>
  <a class="btn" href="view_categories.php">عرض الفئات</a>
  <a class="btn" href="add_news.php">إضافة خبر</a>
  <a class="btn" href="view_news.php">عرض الأخبار</a>
  <a class="btn" href="deleted_news.php">الأخبار المحذوفة</a>
</div>
<?php include 'footer.php'; ?>
