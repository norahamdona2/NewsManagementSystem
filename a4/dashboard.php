<?php
include 'db.php'; session_start();
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
include 'header.php';
?>
<h1>لوحة التحكم</h1>
<p style='text-align:center;'>اختر من القائمة العلوية لإدارة الفئات أو الأخبار.</p>
<?php include 'footer.php'; ?>