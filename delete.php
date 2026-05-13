<?php
include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,"SELECT * FROM files WHERE id='$id'");
$row = mysqli_fetch_assoc($result);

unlink("uploads/".$row['stored_name']);

mysqli_query($conn,"DELETE FROM files WHERE id='$id'");

header("Location:index.php");
?>