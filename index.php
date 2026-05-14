<?php 
session_start();
if (isset($_SESSION['id'])) {

	include "DB_connection.php";
	include "app/Model/Task.php";
	include "app/Model/User.php";

	// Only show stats for the logged-in user's tasks
	$user_id = $_SESSION['id'];
	$tasks = get_all_tasks($conn, $user_id);
	$num_task = is_array($tasks) ? count($tasks) : 0;
	$due_today_tasks = get_all_tasks_due_today($conn, $user_id);
	$due_today = is_array($due_today_tasks) ? count($due_today_tasks) : 0;

	// Removed due date and notification logic

	// Pending, in progress, completed counts for this user
	$pending = 0;
	$in_progress = 0;
	$completed = 0;
	if (is_array($tasks)) {
		foreach ($tasks as $task) {
			if ($task['status'] == 'pending') $pending++;
			if ($task['status'] == 'in_progress') $in_progress++;
			if ($task['status'] == 'completed') $completed++;
			
		}
	}
 ?>
<!DOCTYPE html>
<html>
<head>
	<title>Dashboard</title>
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<input type="checkbox" id="checkbox">
	<?php include "inc/header.php" ?>
	<div class="body">
		<?php include "inc/nav.php" ?>
		<section class="section-1">
			<div class="dashboard">
				<div class="dashboard-item">
					<i class="fa fa-tasks"></i>
					<span><?=$num_task?> All Tasks</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-calendar"></i>
					<span><?=$due_today?> Due Today</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-square-o"></i>
					<span><?=$pending?> Pending</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-check-square-o"></i>
					<span><?=$completed?> Completed</span>
				</div>
			</div>
		</section>
	</div>

<script type="text/javascript">
	var active = document.querySelector("#navList li:nth-child(1)");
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