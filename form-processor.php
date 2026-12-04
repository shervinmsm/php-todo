<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';
    $id = (int)($_POST['id'] ?? 0);
    $title = trim($_POST['title'] ?? '');

    if ($action === 'add' && $title !== '') {

        $statement = $db->prepare(
            "INSERT INTO tasks (title) VALUES (:title)"
        );
        $statement->execute(['title' => $title]);

    
    } 

    // اعمال تغییرات ویرایش
    elseif ($action === 'save' && $title !== '') { 

        $statement = $db->prepare(
            "UPDATE tasks SET title = :title WHERE id = :id"
        );
        $statement->execute([
            'title' => $title,
            'id' => $id
        ]);

    } elseif ($action === 'toggle') {

        $statement = $db->prepare(
            "UPDATE tasks SET is_done = NOT is_done WHERE id = :id"
        );
        $statement->execute(['id' => $id]);

    } elseif ($action === 'delete') {

        $statement = $db->prepare(
            "DELETE FROM tasks WHERE id = :id"
        );
        $statement->execute(['id' => $id]);
    }

    header('Location: index.php');
    exit;
}

// نشان دادن کارها
$result = $db->query(
    "SELECT * FROM tasks ORDER BY is_done ASC, id DESC"
);
$tasks = $result->fetchAll(PDO::FETCH_ASSOC);

// ویرایش
$taskToEdit = null;

if (isset($_GET['edit'])) {

    $statement = $db->prepare(
        "SELECT * FROM tasks WHERE id = :id"
    );
    $statement->execute(['id' => (int)$_GET['edit']]);

    $taskToEdit = $statement->fetch(PDO::FETCH_ASSOC);
}

// Set form variables
$action = 'add';
$editId = '';
$title = '';
$buttonText = 'افزودن';

if ($taskToEdit) {

    $action = 'save';
    $editId = $taskToEdit['id'];
    $title = $taskToEdit['title'];
    $buttonText = 'ذخیره ویرایش';
}
?>
