<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "ppdb_online";

$conn = mysqli_connect("localhost","root","","ppdb_online");

if(!$conn){
echo "Koneksi gagal";
}
?>