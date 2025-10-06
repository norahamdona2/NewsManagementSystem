<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "news_db";
$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) { die("فشل الاتصال بقاعدة البيانات: " . $conn->connect_error); }
mysqli_set_charset($conn, "utf8mb4");
?>
