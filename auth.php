<?php
session_start();
if($_POST['u']=="admin" && $_POST['p']=="123"){
$_SESSION['login']=true;
header("Location:dashboard.php");
}else{
echo "Login gagal";
}
?>