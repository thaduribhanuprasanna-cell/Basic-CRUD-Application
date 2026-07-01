<?php
include("../auth/auth_check.php");
include("../config/db.php");

$result=mysqli_query($conn,"SELECT * FROM posts ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>View Posts</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h2>All Posts</h2>

<a href="create.php" class="btn btn-primary mb-3">Add Post</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Title</th>
<th>Content</th>
<th>Date</th>
<th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['title']; ?></td>

<td><?php echo $row['content']; ?></td>

<td><?php echo $row['created_at']; ?></td>

<td>

<a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>

<a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this post?')">Delete</a>

</td>

</tr>

<?php } ?>

</table>

<a href="../dashboard.php" class="btn btn-secondary">Dashboard</a>

</div>

</body>
</html>