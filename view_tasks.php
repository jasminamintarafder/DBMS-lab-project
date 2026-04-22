<?php
require 'db.php';
$sql = "SELECT ta.assignment_id, t.title, t.description, tc.category_name, 
               u.full_name AS assigned_to, s.status_name
        FROM task_assignments ta
        JOIN tasks t ON ta.task_id = t.task_id
        JOIN task_categories tc ON t.category_id = tc.category_id
        JOIN users u ON ta.assigned_to = u.user_id
        JOIN task_status s ON ta.status_id = s.status_id";
$stmt = $pdo->query($sql);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>

<head>
    <title>View Tasks</title>
</head>

<body>
    <h2>All Tasks</h2>
    <table border="1">
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Category</th>
            <th>Assigned To</th>
            <th>Status</th>
        </tr>
        <?php foreach ($tasks as $task): ?>
            <tr>
                <td><?= htmlspecialchars($task['title']) ?></td>
                <td><?= htmlspecialchars($task['description']) ?></td>
                <td><?= htmlspecialchars($task['category_name']) ?></td>
                <td><?= htmlspecialchars($task['assigned_to']) ?></td>
                <td><?= htmlspecialchars($task['status_name']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>

</html>