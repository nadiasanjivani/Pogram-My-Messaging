<?php

include "koneksi.php";

$id = $_POST['id'];
$username = $_POST['username'];
$message = $_POST['message'];

mysqli_query($conn,"UPDATE messages 
SET username='$username', message='$message'
WHERE id=$id");

header("Location:index.php");

?>