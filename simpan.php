<?php
include"koneksi.php";
mysqli_query($conn,"INSERT INTO mahasiswa(nama,nim)
VALUES('$_POST[nama]','$_POST[nim]')");
header("Location:mahasiswa.php");
?>