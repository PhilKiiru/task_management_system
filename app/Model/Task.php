<?php


function insert_task($conn, $data){
	$sql = "INSERT INTO tasks (title, description, assigned_to, due_date) VALUES(?,?,?,?)";
	$stmt = $conn->prepare($sql);
	$stmt->execute($data);
}

function get_all_tasks($conn, $user_id){
	$sql = "SELECT * FROM tasks WHERE assigned_to = ? ORDER BY id DESC";
	$stmt = $conn->prepare($sql);
	$stmt->execute([$user_id]);

	if($stmt->rowCount() > 0){
		$tasks = $stmt->fetchAll();
	}else $tasks = 0;

	return $tasks;
}

function get_all_tasks_due_today($conn, $user_id){
    $sql = "SELECT * FROM tasks WHERE due_date = CURDATE() AND status != 'completed' AND assigned_to = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    if($stmt->rowCount() > 0){
        $tasks = $stmt->fetchAll();
    }else $tasks = 0;
    return $tasks;
}

function get_all_tasks_overdue($conn, $user_id){
    $sql = "SELECT * FROM tasks WHERE due_date < CURDATE() AND status != 'completed' AND assigned_to = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    if($stmt->rowCount() > 0){
        $tasks = $stmt->fetchAll();
    }else $tasks = 0;
    return $tasks;
}

function get_all_tasks_NoDeadline($conn, $user_id){
    $sql = "SELECT * FROM tasks WHERE status != 'completed' AND (due_date IS NULL OR due_date = '0000-00-00' OR due_date = '') AND assigned_to = ? ORDER BY id DESC";
    $stmt = $conn->prepare($sql);
    $stmt->execute([$user_id]);
    if($stmt->rowCount() > 0){
        $tasks = $stmt->fetchAll();
    }else $tasks = 0;
    return $tasks;
}

function delete_task($conn, $data){
	$sql = "DELETE FROM tasks WHERE id=? ";
	$stmt = $conn->prepare($sql);
	$stmt->execute($data);
}

function get_task_by_id($conn, $id){
	$sql = "SELECT * FROM tasks WHERE id =? ";
	$stmt = $conn->prepare($sql);
	$stmt->execute([$id]);

	if($stmt->rowCount() > 0){
		$task = $stmt->fetch();
	}else $task = 0;

	return $task;
}
function count_tasks($conn){
	$sql = "SELECT id FROM tasks";
	$stmt = $conn->prepare($sql);
	$stmt->execute([]);

	return $stmt->rowCount();
}

function update_task($conn, $data){
	$sql = "UPDATE tasks SET title=?, description=?, due_date=? WHERE id=?";
	$stmt = $conn->prepare($sql);
	$stmt->execute($data);
}

function update_task_status($conn, $data){
	$sql = "UPDATE tasks SET status=? WHERE id=?";
	$stmt = $conn->prepare($sql);
	$stmt->execute($data);
}


// Removed get_all_tasks_by_id (assigned_to logic)



function count_pending_tasks($conn){
	$sql = "SELECT id FROM tasks WHERE status = 'pending'";
	$stmt = $conn->prepare($sql);
	$stmt->execute([]);

	return $stmt->rowCount();
}

function count_in_progress_tasks($conn){
	$sql = "SELECT id FROM tasks WHERE status = 'in_progress'";
	$stmt = $conn->prepare($sql);
	$stmt->execute([]);

	return $stmt->rowCount();
}

function count_completed_tasks($conn){
	$sql = "SELECT id FROM tasks WHERE status = 'completed'";
	$stmt = $conn->prepare($sql);
	$stmt->execute([]);

	return $stmt->rowCount();
}

// Removed count_my_tasks (assigned_to logic)

// Removed count_my_tasks_overdue (assigned_to logic)

// Removed count_my_tasks_NoDeadline (assigned_to logic)

// Removed count_my_pending_tasks (assigned_to logic)

// Removed count_my_in_progress_tasks (assigned_to logic)

// Removed count_my_completed_tasks (assigned_to logic)