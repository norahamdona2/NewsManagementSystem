<?php include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'header.php'; ?>
<h2>قائمة الفئات</h2>
<table>
<tr><th>ID</th><th>اسم الفئة</th></tr>
<?php
$res = $conn->query("SELECT * FROM categories");
while ($row = $res->fetch_assoc()) {
  echo "<tr><td>{$row['id']}</td><td>".htmlspecialchars($row['name'])."</td></tr>";
}
?>
</table>
<?php include 'footer.php'; ?>
