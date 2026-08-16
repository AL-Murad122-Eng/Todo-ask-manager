<?php 
// تضمين ملف الاتصال بقاعدة البيانات لنتمكن من تنفيذ الاستعلامات
include 'db.php';

// 1. معالجة الحذف الجماعي: التحقق مما إذا تم الضغط على زر حذف المحدد وأن هناك مربعات تم اختيارها
if (isset($_POST['delete_selected']) && isset($_POST['task_ids'])) {
    // تحويل مصفوفة الأرقام المعرّفة (IDs) إلى نص فاصلة لتنفيذ أمر الحذف دفعة واحدة
    $ids = implode(',', $_POST['task_ids']);
    $conn->query("DELETE FROM tasks WHERE id IN ($ids)");
    // إعادة توجيه الصفحة لتحديث العرض بعد الحذف
    header("Location: index.php");
    exit();
}

// 2. معالجة التعديل: التحقق من إرسال بيانات التعديل وحفظ الاسم الجديد في قاعدة البيانات
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $task_name = $_POST['task_name'];
    
    // التأكد من أن حقل النص ليس فارغاً قبل التحديث
    if ($task_name != "") {
        $conn->query("UPDATE tasks SET task_name = '$task_name' WHERE id = $id");
        header("Location: index.php");
        exit();
    }
}

// 3. التحقق مما إذا كان المستخدم قد ضغط على رابط "تعديل" لجلب بيانات تلك المهمة حصرياً
$edit_mode = false;
$edit_id = "";
$edit_name = "";

if (isset($_GET['edit'])) {
    $edit_mode = true;
    $edit_id = $_GET['edit'];
    // جلب بيانات المهمة المحددة من قاعدة البيانات لعرضها داخل حقل الإدخال
    $res = $conn->query("SELECT * FROM tasks WHERE id = $edit_id");
    $row = $res->fetch_assoc();
    $edit_name = $row['task_name'];
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>تطبيق المهام</title>
    <style>
        /* تنسيقات أساسية وبسيطة جداً للصفحة */
        body { font-family: Tahoma; text-align: center; margin-top: 30px; background: #f9f9f9; }
        .box { background: white; width: 400px; margin: auto; padding: 20px; border: 1px solid #ccc; border-radius: 5px; }
        input[type="text"] { padding: 5px; width: 230px; }
        button { padding: 5px 10px; cursor: pointer; }
        ul { list-style: none; padding: 0; text-align: right; }
        li { padding: 6px 0; border-bottom: 1px dashed #ddd; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>

<div class="box">
    <h2>مهام م.مشرف مراد</h2>

    <!-- الشرط الأول: إذا كنا في وضع التعديل نعرض نموذج الحفظ، وإلا نعرض نموذج الإضافة العادي -->
    <?php if ($edit_mode): ?>
        <!-- نموذج تعديل المهمة ويرسل البيانات لنفس الصفحة index.php -->
        <form method="POST" action="index.php">
            <!-- مرسل مخفي يحمل رقم المهمة (ID) المراد تعديلها -->
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <!-- حقل نصي يحتوي مسبقاً على اسم المهمة القديم لتعديله -->
            <input type="text" name="task_name" value="<?php echo $edit_name; ?>" required>
            <button type="submit" name="update">حفظ</button>
            <a href="index.php">إلغاء</a>
        </form>
    <?php else: ?>
        <!-- نموذج إضافة مهمة جديدة ويرسل البيانات لملف add_task.php منفصلاً كما طلبت سابقاً -->
        <form method="POST" action="add_task.php">
            <input type="text" name="task" placeholder="أكتب مهمة جديدة..." required>
            <button type="submit">إضافة</button>
        </form>
    <?php endif; ?>

    <hr>

    <!-- نموذج يحتوي على جدول عرض المهام وزر حذف المحدد -->
    <form method="POST" action="index.php">
        <div style="text-align: right; margin-bottom: 8px;">
            <!-- خانة تحديد الكل (تعتمد على دالة جافاسكريفت بسيطة جداً) -->
            <input type="checkbox" id="all" onclick="toggle(this)"> <label for="all">تحديد الكل</label>
            <!-- زر حذف المهام المحددة -->
            <button type="submit" name="delete_selected" style="color: red; float: left;">حذف المحدد</button>
        </div>
        <div style="clear: both;"></div>

        <ul>
            <?php
            // استعلام جلب كل المهام المخزنة في قاعدة البيانات لعرضها بترتيبها
            $result = $conn->query("SELECT * FROM tasks");
            while ($row = $result->fetch_assoc()) {
                $id = $row['id'];
                $name = $row['task_name'];
                
                echo "<li>";
                // مربع اختيار خاص بكل مهمة يرسل رقمها ضمن مصفوفة task_ids[] عند الحذف الجماعي
                echo "<div><input type='checkbox' name='task_ids[]' value='$id'> $name</div>";
                echo "<div>";
                // رابط التعديل يرسل رقم المهمة عبر الـ URL بطريقة GET
                echo "<a href='index.php?edit=$id' style='color: blue; text-decoration: none; margin-left: 10px;'>[تعديل]</a>";
                // رابط الحذف الفردي يرسل رقم المهمة لملف delete_task.php مع رسالة تأكيد بسيطة
                echo "<a href='delete_task.php?id=$id' style='color: red; text-decoration: none;' onclick=\"return confirm('هل أنت متأكد؟')\">[حذف]</a>";
                echo "</div>";
                echo "</li>";
            }
            ?>
        </ul>
    </form>
</div>

<!-- دالة جافاسكريفت بسيطة جداً ومسؤولة حصرياً عن تفعيل وفك تحديد جميع المربعات عند الضغط على "تحديد الكل" -->
<script>
function toggle(source) {
    checkboxes = document.getElementsByName('task_ids[]');
    for(var i=0, n=checkboxes.length; i<n; i++) {
        checkboxes[i].checked = source.checked;
    }
}
</script>

</body>
</html>