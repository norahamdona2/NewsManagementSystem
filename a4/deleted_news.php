<?php include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'header.php'; ?>
<h2>الأخبار المحذوفة</h2>
<table><tr><th>المعرف</th><th>العنوان</th><th>الفئة</th></tr>
<?php
$res=$conn->query("SELECT n.*,c.name AS category FROM news n JOIN categories c ON n.category_id=c.id WHERE deleted=1");
while($r=$res->fetch_assoc()) echo "<tr><td>{$r['id']}</td><td>{$r['title']}</td><td>{$r['category']}</td></tr>";
?>
</table>
<?php include 'footer.php'; ?>