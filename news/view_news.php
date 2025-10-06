<?php include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
if (isset($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $conn->query("UPDATE news SET deleted=1 WHERE id=$id");
}
include 'header.php'; ?>
<h2>قائمة الأخبار</h2>
<table>
<tr><th>ID</th><th>الصورة</th><th>العنوان</th><th>الفئة</th><th>إجراءات</th></tr>
<?php
$res = $conn->query("SELECT n.*, c.name AS category FROM news n JOIN categories c ON n.category_id=c.id WHERE deleted=0 ORDER BY n.id DESC");
while ($row = $res->fetch_assoc()) {
  $img = !empty($row['image']) && file_exists("uploads/{$row['image']}") ? "<img class='thumb' src='uploads/{$row['image']}' alt=''>" : "لا توجد صورة";
  echo "<tr><td>{$row['id']}</td><td>$img</td><td>".htmlspecialchars($row['title'])."</td><td>".htmlspecialchars($row['category'])."</td>
  <td>
    <a class='btn' href='edit_news.php?id={$row['id']}'>تعديل</a>
    <a class='btn' href='?delete={$row['id']}' onclick=\"return confirm('هل أنت متأكد من الحذف؟');\">حذف</a>
  </td></tr>";
}
?>
</table>
<?php include 'footer.php'; ?>
