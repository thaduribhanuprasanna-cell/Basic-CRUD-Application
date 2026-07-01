<?php
include("auth/auth_check.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<div class="container mt-5">

    <div class="card shadow p-4">

        <h2 class="text-center">Dashboard</h2>

        <hr>

        <h4>Welcome,
            <span class="text-primary">
                <?php echo $_SESSION['username']; ?>
            </span>
        </h4>

        <p>You have successfully logged in.</p>

        <div class="d-grid gap-2">

            <a href="posts/create.php" class="btn btn-primary">
                Create New Post
            </a>

            <a href="posts/read.php" class="btn btn-success">
                View All Posts
            </a>

            <a href="auth/logout.php" class="btn btn-danger">
                Logout
            </a>

        </div>

    </div>

</div>

</body>
</html>