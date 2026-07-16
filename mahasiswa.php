<?php
include"koneksi.php";
$data=mysqli_query($conn,"SELECT * FROM mahasiswa");
echo "<a href=tambah.php>Tambah</a><br><br>";
while($d=mysqli_fetch_array($data)){
echo "$d[id] | $d[nama] | $d[nim]
<a href='edit.php?id=$d[id]'>Edit</a>
<a href='hapus.php?id=$d[id]'>Hapus</a><br>";
}