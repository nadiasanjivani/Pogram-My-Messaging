<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html>
<head>
<title>My Messaging</title>

<style>

body{
font-family: Arial, sans-serif;
background: linear-gradient(135deg,#667eea,#764ba2);
margin:0;
padding:0;
}

.container{
width:500px;
margin:60px auto;
background:white;
padding:30px;
border-radius:12px;
box-shadow:0 6px 20px rgba(0,0,0,0.2);
}

h2{
text-align:center;
margin-bottom:25px;
color:#333;
}

.form-group{
margin-bottom:15px;
}

label{
font-weight:bold;
display:block;
margin-bottom:5px;
}

input, textarea{
width:100%;
padding:12px;
border-radius:8px;
border:1px solid #ccc;
box-sizing:border-box;
}

textarea{
height:90px;
resize:none;
}

button{
background:#667eea;
color:white;
border:none;
padding:12px;
width:100%;
border-radius:8px;
cursor:pointer;
font-size:15px;
}

button:hover{
background:#5563d1;
}

.chat-box{
margin-top:25px;
max-height:300px;
overflow-y:auto;
}

.message{
background:#f5f5f5;
padding:12px;
margin-bottom:12px;
border-radius:8px;
}

.username{
font-weight:bold;
color:#667eea;
}

.time{
font-size:12px;
color:gray;
margin-top:4px;
}

.action{
margin-top:6px;
}

.action a{
text-decoration:none;
font-size:13px;
margin-right:12px;
}

.edit{
color:green;
}

.delete{
color:red;
}

</style>

</head>

<body>

<div class="container">

<h2>💬 My Messaging</h2>

<form method="POST" action="kirim.php">

<div class="form-group">
<label>Nama</label>
<input type="text" name="username" placeholder="Masukkan nama..." required>
</div>

<div class="form-group">
<label>Pesan</label>
<textarea name="message" placeholder="Tulis pesan..." required></textarea>
</div>

<button type="submit">Kirim Pesan</button>

</form>

<div class="chat-box">

<?php
$data = mysqli_query($conn,"SELECT * FROM messages ORDER BY id DESC");

while($row = mysqli_fetch_array($data)){
?>

<div class="message">

<div class="username">
<?php echo $row['username']; ?>
</div>

<div>
<?php echo $row['message']; ?>
</div>

<div class="time">
<?php echo $row['created_at']; ?>
</div>

<div class="action">

<a class="edit" href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>

<a class="delete" href="hapus.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Yakin ingin menghapus pesan ini?')">Hapus</a>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>