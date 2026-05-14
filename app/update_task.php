<?php 
session_start();
if (isset($_SESSION['id'])) {

if (isset($_POST['id']) && isset($_POST['title']) && isset($_POST['description']) && isset($_POST['due_date'])) {
	include "../DB_connection.php";

    function validate_input($data) {
	  $data = trim($data);
	  $data = stripslashes($data);
	  $data = htmlspecialchars($data);
	  return $data;
	}

	$title = validate_input($_POST['title']);
	$description = validate_input($_POST['description']);
	$id = validate_input($_POST['id']);
	$due_date = validate_input($_POST['due_date']);

	if (empty($title)) {
		$em = "Title is required";
		header("Location: ../edit_task.php?error=$em&id=$id");
	    exit();
	}else if (empty($description)) {
		$em = "Description is required";
		header("Location: ../edit_task.php?error=$em&id=$id");
	    exit();
	}else {
    
       include "Model/Task.php";

	   // Only allow update if the task belongs to the logged-in user
	   $task = get_task_by_id($conn, $id);
	   if ($task == 0 || $task['assigned_to'] != $_SESSION['id']) {
		   $em = "Unauthorized action.";
		   header("Location: ../tasks.php?error=$em");
		   exit();
	   }
	$data = array($title, $description, $due_date, $id);
	update_task($conn, $data);

       $em = "Task updated successfully";
		header("Location: ../edit_task.php?success=$em&id=$id");
	    exit();

    
	}
}else {
   $em = "Unknown error occurred";
	header("Location: ../edit_task.php?error=$em");
   exit();
}

}else{ 
   $em = "First login";
   header("Location: ../login.php?error=$em");
   exit();
}