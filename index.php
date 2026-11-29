<?php
require_once 'config.php';
require_once 'db.php';
require_once 'task.php';

header('Content-Type: text/html; charset=utf-8');

// تابع کمکی برای جلوگیری از XSS هنگام نمایش متن
function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

$priorityLabels = ['low' => 'کم', 'medium' => 'متوسط', 'high' => 'زیاد'];
$taskModel = new Task($db);

// ---------- پردازش فرم‌ها ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = $_POST['action'] ?? '';
    $id       = (int)($_POST['id'] ?? 0);
    $title    = trim($_POST['title'] ?? '');
    $priority = $_POST['priority'] ?? 'medium';

    switch ($action) {
        case 'create':
            if ($title !== '') {
                $taskModel->create($title, $priority);
            }
            break;
        case 'update':
            if ($title !== '' && $id > 0) {
                $taskModel->update($id, $title, $priority);
            }
            break;
        case 'toggle':
            $taskModel->toggleDone($id);
            break;
        case 'delete':
            $taskModel->delete($id);
            break;
    }

    // بعد از هر عملیات به صفحه‌ی اصلی برمی‌گردیم تا با رفرش، فرم دوباره ارسال نشود
    header('Location: index.php');
    exit;
}

// ---------- آماده‌سازی داده برای نمایش ----------
$editing = isset($_GET['edit']) ? $taskModel->find((int)$_GET['edit']) : null;
$tasks   = $taskModel->all();
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>لیست کارها</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>لیست کارها</h1>

    <!-- فرم افزودن / ویرایش -->
    <form method="post" class="task-form">
        <input type="hidden" name="action" value="<?= $editing ? 'update' : 'create' ?>">
        <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= (int)$editing['id'] ?>">
        <?php endif; ?>

        <input type="text" name="title" placeholder="عنوان کار" required
               value="<?= $editing ? e($editing['title']) : '' ?>">

        <label for="priority">اولویت:</label>
        <select name="priority" id="priority">
            <?php foreach ($priorityLabels as $value => $label): ?>
                <option value="<?= $value ?>"
                    <?= ($editing ? $editing['priority'] : 'medium') === $value ? 'selected' : '' ?>>
                    <?= $label ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit"><?= $editing ? 'ذخیره‌ی ویرایش' : 'افزودن' ?></button>
        <?php if ($editing): ?>
            <a href="index.php">انصراف</a>
        <?php endif; ?>
    </form>

    <!-- نمایش لیست -->
    <h2>کارها (<?= count($tasks) ?>)</h2>

    <?php if (count($tasks) === 0): ?>
        <p>هنوز کاری ثبت نشده است.</p>
    <?php endif; ?>

    <?php foreach ($tasks as $task): ?>
        <div class="task <?= $task['is_done'] ? 'done' : '' ?>">
            <span class="title"><?= e($task['title']) ?></span>
            <span class="badge">اولویت: <?= $priorityLabels[$task['priority']] ?></span>

            <form method="post" class="inline">
                <input type="hidden" name="action" value="toggle">
                <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                <button type="submit"><?= $task['is_done'] ? 'بازگردانی' : 'انجام شد' ?></button>
            </form>

            <a href="?edit=<?= (int)$task['id'] ?>">ویرایش</a>

            <form method="post" class="inline" onsubmit="return confirm('این کار حذف شود؟');">
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                <button type="submit">حذف</button>
            </form>
        </div>
    <?php endforeach; ?>
</body>
</html>
