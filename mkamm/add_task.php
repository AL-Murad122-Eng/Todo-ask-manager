<?php
include 'db.php';

// التأكد من إرسال البيانات عبر نموذج البريد
if (isset($_POST['task'])) {
    $task_name = $_POST['task'];

    // التأكد أن الحقل ليس فارغاً
    if (!empty($task_name)) {
        // إدخال المهمة بـ SQL مباشر وواضح
        $conn->query("INSERT INTO tasks (task_name) VALUES ('$task_name')");
    }
}

// العودة للصفحة الرئيسية بعد الإضافة
header("Location: index.php");
exit();
?>

