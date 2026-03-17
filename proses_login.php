<?php

session_start();
include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM admin 
WHERE username='$_POST[username]'
AND password='$_POST[password]'");

$cek = mysqli_num_rows($data);

if($cek>0){

$_SESSION['login']=true;

header("location:../admin/dashboard.php");

}else{

echo "Login gagal";

}

?>