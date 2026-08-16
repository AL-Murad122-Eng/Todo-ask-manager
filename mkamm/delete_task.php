<?php
include 'db.php';

// التأكد من وجود رقم الـ id في الرابط
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // تنفيذ أمر الحذف المباشر
    $conn->query("DELETE FROM tasks WHERE id = $id");
}

// العودة للصفحة الرئيسية بعد الحذف
header("Location: index.php");
exit();
?>
