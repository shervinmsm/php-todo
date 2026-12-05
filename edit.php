<?php
require 'database/config.php';
require 'database/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = $db->prepare("SELECT * FROM tasks WHERE id = :id");
    $query->execute(['id' => $id]);
    $task = $query->fetch();
}

if (isset($_POST['save'])) {
    $title = trim($_POST['title']);

    if ($title !== '') {
        $query = $db->prepare("UPDATE tasks SET title = :title WHERE id = :id");
        $query->execute(['title' => $title, 'id' => $id]);
    }

    header('Location: index.php');
    exit;
}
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
    <?php else: ?>
        <form method="post" class="task-form">
            <input type="text" name="title" value="<?= htmlspecialchars($task['title']) ?>" required>
            <button name="save">ذخیره</button>
        </form>
    <?php endif ?>

</body>
</html>