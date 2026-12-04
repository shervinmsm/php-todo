<?php
require 'database/config.php';
require 'database/db.php';
require 'form-processor.php';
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

    <!-- فرم افزودن و ویرایش -->
    <form method="post" class="task-form">

        <input type="hidden" name="action" value="<?= $action ?>">
        <input type="hidden" name="id" value="<?= $editId ?>">

        <input type="text" name="title"
               placeholder="عنوان کار"
               value="<?= htmlspecialchars($title) ?>"
               required>

        <button type="submit"><?= $buttonText ?></button>

        <?php if ($taskToEdit): ?>
            <a href="index.php">انصراف</a>
        <?php endif; ?>

    </form>

    <!-- نمایش کارها -->
    <h2>کارها (<?= count($tasks) ?>)</h2>

    <?php if (count($tasks) === 0): ?>
        <p>هنوز کاری ثبت نشده است.</p>
    <?php endif; ?>

    <?php foreach ($tasks as $task): ?>

        <?php
        $taskClass = 'task';
        $toggleText = 'انجام شد';

        if ($task['is_done']) {
            $taskClass .= ' done';
            $toggleText = 'بازگردانی';
        }
        ?>

        <div class="<?= $taskClass ?>">

            <span class="title">
                <?= htmlspecialchars($task['title']) ?>
            </span>

            <form method="post" class="inline">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                <button type="submit"><?= $toggleText ?></button>
            </form>

            <a href="?edit=<?= $task['id'] ?>">ویرایش</a>

            <form method="post" class="inline"
                  onsubmit="return confirm('این کار حذف شود؟');">

                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $task['id'] ?>">

                <button type="submit">حذف</button>
            </form>

        </div>

    <?php endforeach; ?>

</body>
</html>
