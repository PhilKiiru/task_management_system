<?php
session_start();
if (isset($_SESSION['id'])) {
    if (isset($_GET['id'])) {
        include "DB_connection.php";
        include "app/Model/Task.php";
        $id = $_GET['id'];
        $task = get_task_by_id($conn, $id);
        // Only allow if the logged-in user owns the task
        if ($task != 0 && $task['assigned_to'] == $_SESSION['id']) {
            if ($task['status'] != 'completed') {
                $data = array('completed', $id);
                update_task_status($conn, $data);
                $msg = "Task marked as completed.";
                header("Location: tasks.php?success=$msg");
                exit();
            } else {
                $msg = "Task is already completed.";
                header("Location: tasks.php?error=$msg");
                exit();
            }
        } else {
            $msg = "Unauthorized action.";
            header("Location: tasks.php?error=$msg");
            exit();
        }
    } else {
        $msg = "Task ID missing.";
        header("Location: tasks.php?error=$msg");
        exit();
    }
} else {
    $msg = "First login";
    header("Location: login.php?error=$msg");
    exit();
}
