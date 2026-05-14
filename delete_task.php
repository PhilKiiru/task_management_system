<?php 
session_start();
if (isset($_SESSION['id'])) {
    include "DB_connection.php";
    include "app/Model/Task.php";
    
    if (!isset($_GET['id'])) {
    	 header("Location: tasks.php");
    	 exit();
    }
    $id = $_GET['id'];
    $task = get_task_by_id($conn, $id);

    // Only allow delete if the logged-in user owns the task
    if ($task == 0 || $task['assigned_to'] != $_SESSION['id']) {
      header("Location: tasks.php");
      exit();
    }

    $data = array($id);
    delete_task($conn, $data);
    $sm = "Deleted Successfully";
    header("Location: tasks.php?success=$sm");
    exit();

 }else{ 
   $em = "First login";
   header("Location: login.php?error=$em");
   exit();
}
 ?>