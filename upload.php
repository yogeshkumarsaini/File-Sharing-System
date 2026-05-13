<?php
include 'db.php';

$file = $_FILES['file']['name'];
$tmp = $_FILES['file']['tmp_name'];

$ext = pathinfo($file, PATHINFO_EXTENSION);
$newName = time().rand(1111,9999).".".$ext;

move_uploaded_file($tmp,"uploads/".$newName);

$code = md5(time().rand());

mysqli_query($conn,"INSERT INTO files(file_name,stored_name,share_code)
VALUES('$file','$newName','$code')");

header("Location:index.php");
?>