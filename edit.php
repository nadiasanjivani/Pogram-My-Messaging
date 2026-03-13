<?php

include "koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM messages WHERE id=$id");

$row = mysqli_fetch_assoc($data);

?>

<form method="POST" action="update.php">

Nama <br>
<input type="text" name="username" value="<?php echo $row['username']; ?>">

<br><br>

Pesan <br>
<textarea name="message"><?php echo $row['message']; ?></textarea>

<br><br>

<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

<button type="submit">Update</button>

</form>