<?php
include 'db.php';

$code = $_GET['code'];

$result = mysqli_query($conn,"SELECT * FROM files WHERE share_code='$code'");
$row = mysqli_fetch_assoc($result);

if($row){
$file = "uploads/".$row['stored_name'];

header("Content-Disposition: attachment; filename=".$row['file_name']);
readfile($file);
}else{
echo "Invalid Link";
}
?>