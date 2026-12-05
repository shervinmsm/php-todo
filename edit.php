<?php
require 'database/config.php';
require 'database/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $statement = $db->prepare("SELECT * FROM tasks WHERE id = :id");
    $statement->execute(['id' => $id]);
    $task = $statement->fetch();
}

if (isset($_POST['save'])) {
    $title = trim($_POST['title']);

    if ($title !== '') {
        $statement = $db->prepare("UPDATE tasks SET title = :title WHERE id = :id");
        $statement->execute(['title' => $title, 'id' => $id]);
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