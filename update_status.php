<?php
require 'db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assignmentId = $_POST['assignment_id'];
    $statusId = $_POST['status_id'];
    $stmt = $pdo->prepare("UPDATE task_assignments SET status_id=? WHERE assignment_id=?");
    $stmt->execute([$statusId, $assignmentId]);
    echo "Status updated.";
}
$tasks = $pdo->query("SELECT ta.assignment_id, t.title FROM task_assignments ta JOIN tasks t ON ta.task_id=t.task_id")->fetchAll();
$statuses = $pdo->query("SELECT * FROM task_status")->fetchAll();
?>
<!DOCTYPE html>
<html>

<head>
    <title>Update Status</title>
</head>

<body>
    <h2>Update Task Status</h2>
    <form method="POST">
        Task: <select name="assignment_id"><?php foreach ($tasks as $t)
            echo "<option value='{$t['assignment_id']}'>{$t['title']}</option>"; ?></select><br>
        Status: <select name="status_id"><?php foreach ($statuses as $s)
            echo "<option value='{$s['status_id']}'>{$s['status_name']}</option>"; ?></select><br>
        <button type="submit">Update</button>
    </form>
</body>

</html>