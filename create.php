<?php
include("../auth/auth_check.php");
include("../config/db.php");

if(isset($_POST['save']))
{
    $title = $_POST['title'];
    $content = $_POST['content'];

    $sql = "INSERT INTO posts(title,content) VALUES('$title','$content')";

    if(mysqli_query($conn,$sql))
    {
        header("Location: read.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Create Post</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Create New Post</h2>

<form method="POST">

<div class="mb-3">
<label>Title</label>
<input type="text" name="title" class="form-control" required>
</div>

<div class="mb-3">
<label>Content</label>
<textarea name="content" class="form-control" rows="5" required></textarea>
</div>

<button class="btn btn-success" name="save">Save Post</button>

<a href="../dashboard.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>
</html>