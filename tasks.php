require_once 'functions_stub.php';
<?php 
session_start();
if (isset($_SESSION['id'])) {
    include "DB_connection.php";
    include "app/Model/Task.php";
    include "app/Model/User.php";
    
    $text = "All Task";
		if (isset($_GET['due_date']) &&  $_GET['due_date'] == "Due Today") {
			$text = "Due Today";
			$tasks = get_all_tasks_due_today($conn, $_SESSION['id']);
			$num_task = is_array($tasks) ? count($tasks) : 0;
		}else{
			 $tasks = get_all_tasks($conn, $_SESSION['id']);
			 $num_task = is_array($tasks) ? count($tasks) : 0;
		}
    $users = get_all_users($conn);
    

 ?>
<!DOCTYPE html>
<html>
<head>
	<title>All Tasks</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">

</head>
<body>
	<input type="checkbox" id="checkbox">
	<?php include "inc/header.php" ?>
	<div class="body">
		<?php include "inc/nav.php" ?>
		<section class="section-1">
			<h4 class="title-2">
				<a href="create_task.php" class="btn">Create Task</a>
				  <a href="tasks.php?due_date=Due Today">Due Today</a>
				<a href="tasks.php">All Tasks</a>
 
			</h4>
         <h4 class="title-2"><?=$text?> (<?=$num_task?>)</h4>
			<?php if (isset($_GET['success'])) {?>
      	  	<div class="success" role="alert">
			  <?php echo stripcslashes($_GET['success']); ?>
			</div>
		<?php } ?>
			<?php if ($tasks != 0) { ?>
			<table class="main-table">
				<tr>
					<th>#</th>
					<th>Title</th>
					<th>Description</th>
					
					   <th>Due Date</th>
					<th>Status</th>
					<th>Action</th>
				</tr>
				<?php $i=0; foreach ($tasks as $task) { ?>
				<tr>
					<td><?=++$i?></td>
					<td><?=$task['title']?></td>
					<td><?=$task['description']?></td>
					<!-- Removed Assigned To column value -->
					<td><?php if($task['due_date'] == "") echo "No Deadline";
								 else echo $task['due_date'];
						?></td>
	            <td><?=$task['status']?></td>
					<td>
						<a href="edit_task.php?id=<?=$task['id']?>" class="edit-btn">Edit</a>
						<a href="delete_task.php?id=<?=$task['id']?>" class="delete-btn">Delete</a>
						<?php if ($task['status'] != 'completed') { ?>
							<a href="mark_complete.php?id=<?=$task['id']?>" class="complete-btn" onclick="return confirm('Mark this task as completed?');">Mark as Completed</a>
						<?php } ?>
					</td>
				</tr>
			   <?php	} ?>
			</table>
		<?php }else { ?>
			<h3>Empty</h3>
		<?php  }?>
			
		</section>
	</div>

<script type="text/javascript">
	var active = document.querySelector("#navList li:nth-child(4)");
	active.classList.add("active");
</script>
</body>
</html>
<?php }else{ 
   $em = "First login";
   header("Location: login.php?error=$em");
   exit();
}
 ?>