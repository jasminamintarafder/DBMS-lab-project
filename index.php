<?php
// Simple Home Page for Employee Task Manager
?>
<!DOCTYPE html>
<html>

<head>
    <title>Employee Task Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            text-align: center;
            padding: 50px;
        }

        h1 {
            color: #333;
        }

        a {
            display: inline-block;
            margin: 10px;
            padding: 10px 20px;
            text-decoration: none;
            background-color: #007bff;
            color: white;
            border-radius: 5px;
        }

        a:hover {
            background-color: #0056b3;
        }

        .menu {
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <h1>Employee Task Manager</h1>
    <div class="menu">
        <a href="view_tasks.php">View All Tasks</a>
        <a href="insert_task.php">Add New Task (Admin)</a>
        <a href="update_status.php">Update Task Status (Employee)</a>
    </div>
</body>

</html>