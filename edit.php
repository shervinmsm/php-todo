<?php
require 'database/config.php';
require 'database/db.php';

$id = $_GET['id'] ?? 0;

if (isset($_POST['save'])) {
    $title = trim($_POST['title']);

    if ($title !== '') {
        $statement = $db->prepare("UPDATE tasks SET title = :title WHERE id = :id");
        $statement->execute(['title' => $title, 'id' => $id]);
    }

    header('Location: index.php');
    exit;
}

$statement = $db->prepare("SELECT * FROM tasks WHERE id = :id");
$statement->execute(['id' => $id]);
$task = $statement->fetch();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>ویرایش کار</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>ویرایش کار</h1>

    <?php if (empty($task)): ?>
        <p>کاری یافت نشد.</p>
        <a href="index.php">بازگشت</a>
    <?php else: ?>
        <form method="post" class="task-form">
            <input type="text" name="title"
                   value="<?= htmlspecialchars($task['title']) ?>" required>
            <button name="save">ذخیره</button>
            <a href="index.php">انصراف</a>
        </form>
    <?php endif ?>

</body>
</html>