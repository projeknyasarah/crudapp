<?php
include"koneksi.php";
mysqli_query($conn,"UPDATE mahasiswa SET
nama='$_POST[nama]',
nim='$_POST[nim]'
WHERE id='$_POST[id]'");
header("Location:mahasiswa.php");
?>