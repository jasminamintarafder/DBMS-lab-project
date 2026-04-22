<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $cat = $_POST['category_id'];
    $assignedTo = $_POST['assigned_to'];
    $assignedBy = 1; // Hardcoded Admin for demo
    $status = 1; // Not Started

    $pdo->beginTransaction();
    $stmt1 = $pdo->prepare("INSERT INTO tasks (title, description, category_id) VALUES (?, ?, ?)");
    $stmt1->execute([$title, $desc, $cat]);
    $taskId = $pdo->lastInsertId();

    $stmt2 = $pdo->prepare("INSERT INTO task_assignments (task_id, assigned_to, assigned_by, status_id) VALUES (?, ?, ?, ?)");
    $stmt2->execute([$taskId, $assignedTo, $assignedBy, $status]);

    $pdo->commit();
    echo "Task added successfully.";
}
$users = $pdo->query("SELECT user_id, full_name FROM users WHERE role='employee'")->fetchAll();
$cats = $pdo->query("SELECT * FROM task_categories")->fetchAll();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Add Task</title>
</head>

<body>
    <h2>Add Task</h2>
    <form method="POST">
        Title: <input type="text" name="title" required><br>
        Description: <textarea name="description"></textarea><br>
        Category: <select name="category_id"><?php foreach ($cats as $c)
            echo "<option value='{$c['category_id']}'>{$c['category_name']}</option>"; ?></select><br>
        Assign To: <select name="assigned_to"><?php foreach ($users as $u)
            echo "<option value='{$u['user_id']}'>{$u['full_name']}</option>"; ?></select><br>
        <button type="submit">Add Task</button>
    </form>
</body>

</html>