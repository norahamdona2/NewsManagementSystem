<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
$is_logged = isset($_SESSION['user_id']);
$user_name = $is_logged ? htmlspecialchars($_SESSION['name']) : null;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="style.css">
<title>نظام إدارة الأخبار</title>
</head>
<body>
<header class="topbar">
  <nav class="nav">
    <div class="nav-left">
      <a class="brand" href="<?php echo $is_logged ? 'dashboard.php' : 'login.php'; ?>">📰 إدارة الأخبار</a>
      <ul class="menu">
        <?php if ($is_logged): ?>
          <li><a href="dashboard.php">الرئيسية</a></li>
          <li><a href="add_category.php">إضافة فئة</a></li>
          <li><a href="view_categories.php">عرض الفئات</a></li>
          <li><a href="add_news.php">إضافة خبر</a></li>
          <li><a href="view_news.php">عرض الأخبار</a></li>
          <li><a href="deleted_news.php">الأخبار المحذوفة</a></li>
        <?php else: ?>
          <li><a href="register.php">تسجيل جديد</a></li>
          <li><a href="login.php">تسجيل الدخول</a></li>
        <?php endif; ?>
      </ul>
    </div>
    <div class="nav-right">
      <?php if ($is_logged): ?>
        <span class="user">مرحباً، <strong><?php echo $user_name; ?></strong></span>
        <a class="btn-logout" href="logout.php">تسجيل الخروج</a>
      <?php endif; ?>
    </div>
  </nav>
</header>
<div class="container">
