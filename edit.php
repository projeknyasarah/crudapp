<?php
include"koneksi.php";
$d=mysqli_fetch_array(mysqli_query($conn,"SELECT * FROM mahasiswa WHERE id=$_GET[id]"));
?>
<form method="post" action="update.php">
<input type="hidden" name="id" value="<?=$d['id']?>">
Nama <input name="nama" value="<?=$d['nama']?>"><br>
NIM <input name="nim" value="<?=$d['nim']?>"><br>
<button>Update</button>
</form>