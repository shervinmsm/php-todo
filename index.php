<?php
require_once 'database/config.php';
require_once 'database/db.php';   // creates $db, our database connection

header('Content-Type: text/html; charset=utf-8');

// Makes text safe to print inside HTML (prevents XSS)
function escapeHtml(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// ---------- 1) Handle the forms: add, save (edit), toggle, delete ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id     = (int)($_POST['id'] ?? 0);
    $title  = trim($_POST['title'] ?? '');

    if ($action === 'add' && $title !== '') {
        $statement = $db->prepare('INSERT INTO tasks (title) VALUES (:title)');
        $statement->execute(['title' => $title]);
    }

    if ($action === 'save' && $title !== '') {
        $statement = $db->prepare('UPDATE tasks SET title = :title WHERE id = :id');
        $statement->execute(['title' => $title, 'id' => $id]);
    }

    if ($action === 'toggle') {
        $statement = $db->prepare('UPDATE tasks SET is_done = 1 - is_done WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    if ($action === 'delete') {
        $statement = $db->prepare('DELETE FROM tasks WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    // Go back to the main page so refreshing does not send the form again
    header('Location: index.php');
    exit;
}

// ---------- 2) Read the data we want to show ----------
$tasks = $db->query('SELECT * FROM tasks ORDER BY is_done ASC, id DESC')->fetchAll(PDO::FETCH_ASSOC);

// If the page was opened with ?edit=5, load that task to fill the form
$taskToEdit = null;
if (isset($_GET['edit'])) {
    $statement = $db->prepare('SELECT * FROM tasks WHERE id = :id');
    $statement->execute(['id' => (int)$_GET['edit']]);
    $taskToEdit = $statement->fetch(PDO::FETCH_ASSOC);
}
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

    <!-- Add / edit form -->
    <form method="post" class="task-form">
        <input type="hidden" name="action" value="<?= $taskToEdit ? 'save' : 'add' ?>">
        <?php if ($taskToEdit): ?>
            <input type="hidden" name="id" value="<?= $taskToEdit['id'] ?>">
        <?php endif; ?>

        <input type="text" name="title" placeholder="عنوان کار" required
               value="<?= $taskToEdit ? escapeHtml($taskToEdit['title']) : '' ?>">

        <button type="submit"><?= $taskToEdit ? 'ذخیره‌ی ویرایش' : 'افزودن' ?></button>
        <?php if ($taskToEdit): ?>
            <a href="index.php">انصراف</a>
        <?php endif; ?>
    </form>

    <!-- Task list -->
    <h2>کارها (<?= count($tasks) ?>)</h2>

    <?php if (count($tasks) === 0): ?>
        <p>هنوز کاری ثبت نشده است.</p>
    <?php endif; ?>

    <?php foreach ($tasks as $task): ?>
        <div class="task <?= $task['is_done'] ? 'done' : '' ?>">
            <span class="title"><?= escapeHtml($task['title']) ?></span>

            <form method="post" class="inline">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                <button type="submit"><?= $task['is_done'] ? 'بازگردانی' : 'انجام شد' ?></button>
            </form>

            <a href="?edit=<?= $task['id'] ?>">ویرایش</a>

            <form method="post" class="inline" onsubmit="return confirm('این کار حذف شود؟');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $task['id'] ?>">
                <button type="submit">حذف</button>
            </form>
        </div>
    <?php endforeach; ?>
</body>
</html>