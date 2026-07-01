<?php
include("../auth/auth_check.php");
include("../config/db.php");

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM posts WHERE id='$id'");
$row=mysqli_fetch_assoc($result);

if(isset($_POST['update']))
{
$title=$_POST['title'];
$content=$_POST['content'];

mysqli_query($conn,"UPDATE posts SET title='$title',content='$content' WHERE id='$id'");

header("Location: read.php");
exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Post</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>Edit Post</h2>

<form method="POST">

<div class="mb-3">

<label>Title</label>

<input type="text" name="title" class="form-control" value="<?php echo $row['title']; ?>">

</div>

<div class="mb-3">

<label>Content</label>

<textarea name="content" class="form-control" rows="5"><?php echo $row['content']; ?></textarea>

</div>

<button class="btn btn-success" name="update">Update</button>

<a href="read.php" class="btn btn-secondary">Back</a>

</form>

</div>

</body>
</html>