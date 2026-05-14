<?php
session_start();
if (isset($_SESSION["user"])) {
   header("Location: index.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" integrity="sha384-Zenh87qX5JnK2Jl0vWa8Ck2rdkQ2Bzep5IDxbcnCeuOxjzrPF/et3URy9Bv1WTRi" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container d-flex align-items-center justify-content-center min-vh-100">
        <div class="w-100" style="max-width: 400px;">
            <h2 class="text-center mb-4">Registration</h2>
        <?php
        if (isset($_POST["submit"])) {
           $full_name = $_POST["full_name"];
           $user_name = $_POST["username"];
           $email = $_POST["email"];
           $password = $_POST["password"];
           $passwordHash = password_hash($password, PASSWORD_DEFAULT);

           $errors = array();

           if (empty($full_name) || empty($user_name) || empty($email) || empty($password)) {
               array_push($errors, "All fields are required");
           }
           if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
               array_push($errors, "Email is not valid");
           }
           require_once "DB_connection.php";
           $sql = "SELECT * FROM users WHERE email = :email";
           $stmt = $conn->prepare($sql);
           $stmt->bindParam(":email", $email);
           $stmt->execute();
           if ($stmt->rowCount() > 0) {
               array_push($errors, "Email already exists!");
           }
           if (count($errors) > 0) {
               foreach ($errors as $error) {
                   echo "<div class='alert alert-danger'>$error</div>";
               }
           } else {
               $sql = "INSERT INTO users (full_name, username, email, password) VALUES (:full_name, :username, :email, :password)";
               $stmt = $conn->prepare($sql);
               $stmt->bindParam(":full_name", $full_name);
               $stmt->bindParam(":username", $user_name);
               $stmt->bindParam(":email", $email);
               $stmt->bindParam(":password", $passwordHash);
               if ($stmt->execute()) {
                   echo "<div class='alert alert-success'>You are registered successfully.</div>";
               } else {
                   die("Something went wrong");
               }
           }
        }

        
        ?>
        <form action="register.php" method="post">
            <div class="form-group mb-3">
                <input type="text" class="form-control" name="full_name" placeholder="Full Name:" required>
            </div>
            <div class="form-group mb-3">
                <input type="text" class="form-control" name="username" placeholder="User Name:" required>
            </div>
            <div class="form-group mb-3">
                <input type="email" class="form-control" name="email" placeholder="Email:" required>
            </div>
            <div class="form-group mb-3">
                <input type="password" class="form-control" name="password" placeholder="Password:" required>
            </div>
            <div class="form-btn mb-3">
                <input type="submit" class="btn btn-primary w-100" value="Register" name="submit">
            </div>
        </form>
        <div class="text-center">
            <p>Already Registered? <a href="login.php">Login Here</a></p>
        </div>
        </div>
    </div>
</body>
</html>