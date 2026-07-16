<?php
include"koneksi.php";
mysqli_query($conn,"DELETE FROM mahasiswa WHERE id=$_GET[id]");
header("Location:mahasiswa.php");
?>