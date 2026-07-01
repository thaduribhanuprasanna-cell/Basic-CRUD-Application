<?php
include("../config/db.php");

$message = "";

if(isset($_POST['register'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if(empty($username) || empty($password)){
        $message = "Please fill all fields.";
    }
    else{

        $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

        if(mysqli_num_rows($check) > 0){
            $message = "Username already exists!";
        }
        else{

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users(username,password)
                    VALUES('$username','$hashedPassword')";

            if(mysqli_query($conn,$sql)){
                $message = "Registration Successful!";
            }else{
                $message = "Registration Failed!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card p-4 shadow mx-auto" style="max-width:500px;">

<h2 class="text-center mb-4">User Registration</h2>

<?php
if($message!=""){
    echo "<div class='alert alert-info'>$message</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button type="submit" name="register" class="btn btn-primary w-100">
Register
</button>

</form>

<p class="text-center mt-3">
Already have an account?
<a href="login.php">Login</a>
</p>

</div>

</div>

</body>
</html>