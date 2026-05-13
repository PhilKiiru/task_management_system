<?php 
session_start();
if (isset($_SESSION['id'])) {

	 include "DB_connection.php";
    include "app/Model/Task.php";
    include "app/Model/User.php";

	// Show all dashboard stats to all users
	$todaydue_task = count_tasks_due_today($conn);
	$overdue_task = count_tasks_overdue($conn);
	$nodeadline_task = count_tasks_NoDeadline($conn);
	$num_task = count_tasks($conn);
	$num_users = count_users($conn);
	$pending = count_pending_tasks($conn);
	$in_progress = count_in_progress_tasks($conn);
	$completed = count_completed_tasks($conn);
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
					<i class="fa fa-users"></i>
					<span><?=$num_users?> Users</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-tasks"></i>
					<span><?=$num_task?> All Tasks</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-window-close-o"></i>
					<span><?=$overdue_task?> Overdue</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-clock-o"></i>
					<span><?=$nodeadline_task?> No Deadline</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-exclamation-triangle"></i>
					<span><?=$todaydue_task?> Due Today</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-bell"></i>
					<span><?=$overdue_task?> Notifications</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-square-o"></i>
					<span><?=$pending?> Pending</span>
				</div>
				<div class="dashboard-item">
					<i class="fa fa-spinner"></i>
					<span><?=$in_progress?> In progress</span>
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