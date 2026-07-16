<?php
session_start();
if(!isset($_SESSION['login']))header("Location:login.php");
?>
<h2>Dashboard</h2>
<a href="mahasiswa.php">Kelola Data</a><br>
<a href="logout.php">Logout</a>