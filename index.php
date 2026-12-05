<?php
require 'database/config.php';
require 'database/db.php';

if (isset($_POST['add'])) {
    $title = trim($_POST['title']);

    if ($title !== '') {
        $statement = $db->prepare("INSERT INTO tasks (title) VALUES (:title)");
        $statement->execute(['title' => $title]);
    }

    header('Location: index.php');
    exit;
}

if (isset($_POST['toggle'])) {
    $statement = $db->prepare("UPDATE tasks SET is_done = NOT is_done WHERE id = :id");
    $statement->execute(['id' => $_POST['id']]);

    header('Location: index.php');
    exit;
}

if (isset($_POST['delete'])) {
    $statement = $db->prepare("DELETE FROM tasks WHERE id = :id");
    $statement->execute(['id' => $_POST['id']]);

    header('Location: index.php');
    exit;
}

$tasks = $db->query("SELECT * FROM tasks ORDER BY is_done ASC, id DESC");
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>لیست کارها</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <h1>لیست کارها</h1>

    <form method="post" class="task-form">
        <input type="text" name="title" placeholder="عنوان کار" required>
        <button name="add">افزودن</button>
    </form>

    <?php if ($tasks->rowCount() === 0): ?>
        <p>هنوز کاری ثبت نشده است.</p>
    <?php endif ?>

    <?php foreach ($tasks as $task): ?>
        <div class="task <?= $task['is_done'] ? 'done' : '' ?>">

            <span class="title"><?= htmlspecialchars($task['title']) ?></span>

            <form method="post" class="inline">
                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                <button name="toggle">
                    <?= $task['is_done'] ? 'بازگردانی' : 'انجام شد' ?>
                </button>
                <a href="edit.php?id=<?= $task['id'] ?>">ویرایش</a>
                <button name="delete">حذف</button>
            </form>

        </div>
    <?php endforeach ?>

</body>
</html>