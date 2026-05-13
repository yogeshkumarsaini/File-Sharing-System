<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
<title>File Sharing System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
background:#f4f6f9;
}
.card{
border-radius:15px;
}
</style>
</head>
<body>

<div class="container mt-5">

<div class="card shadow p-4">
<h2 class="text-center mb-4">📁 File Sharing System</h2>

<form action="upload.php" method="POST" enctype="multipart/form-data">
<div class="mb-3">
<input type="file" name="file" class="form-control" required>
</div>

<button class="btn btn-primary w-100">Upload File</button>
</form>
</div>

<div class="card shadow p-4 mt-4">
<h4>Uploaded Files</h4>

<table class="table table-bordered mt-3">
<tr>
<th>ID</th>
<th>File Name</th>
<th>Share Link</th>
<th>Action</th>
</tr>

<?php
$result = mysqli_query($conn,"SELECT * FROM files ORDER BY id DESC");

while($row=mysqli_fetch_assoc($result)){
?>

<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['file_name']; ?></td>
<td>
<a target="_blank" href="share.php?code=<?= $row['share_code']; ?>">
Share Link
</a>
</td>

<td>
<a href="delete.php?id=<?= $row['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>