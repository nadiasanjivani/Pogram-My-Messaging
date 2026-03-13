<?php

include "koneksi.php";

$username = $_POST['username'];
$message = $_POST['message'];

mysqli_query($conn,"INSERT INTO messages(username,message)
VALUES('$username','$message')");

header("Location:index.php");

?>