<nav class="side-bar">
	<div class="user-p">
		<a href="profile.php">
			<img src="img/user.jpg" style="cursor:pointer;">
		</a>
		<?php
		// Fetch user's full name if available
		if (!isset($user_sidebar)) {
			if (isset($_SESSION['id'])) {
				include_once __DIR__ . '/../DB_connection.php';
				include_once __DIR__ . '/../app/Model/User.php';
				$user_sidebar = get_user_by_id($conn, $_SESSION['id']);
			}
		}
		?>
		<h4>
			<?php
			if (!empty($user_sidebar['full_name'])) {
				echo htmlspecialchars($user_sidebar['full_name']);
			} else {
				echo '@' . $_SESSION['username'];
			}
			?>
		</h4>
	</div>
	<!-- Navigation Bar for all users -->
	<ul id="navList">
		<li>
			<a href="index.php">
				<i class="fa fa-tachometer" aria-hidden="true"></i>
				<span>Dashboard</span>
			</a>
		</li>
		<!-- Removed Manage Users link -->
		<li>
			<a href="create_task.php">
				<i class="fa fa-plus" aria-hidden="true"></i>
				<span>Create Task</span>
			</a>
		</li>
		<li>
			<a href="tasks.php">
				<i class="fa fa-tasks" aria-hidden="true"></i>
				<span>All Tasks</span>
			</a>
		</li>
		<li>
			<a href="my_task.php">
				<i class="fa fa-tasks" aria-hidden="true"></i>
				<span>My Task</span>
			</a>
		</li>
		<li>
			<a href="profile.php">
				<i class="fa fa-user" aria-hidden="true"></i>
				<span>Profile</span>
			</a>
		</li>
		<li>
			<a href="notifications.php">
				<i class="fa fa-bell" aria-hidden="true"></i>
				<span>Notifications</span>
			</a>
		</li>
		<li>
			<a href="logout.php">
				<i class="fa fa-sign-out" aria-hidden="true"></i>
				<span>Logout</span>
			</a>
		</li>
	</ul>
</nav>