<?php

include "../config/koneksi.php";

$id = $_POST['id_siswa'];
$nama = $_POST['nama'];
$asal = $_POST['asal_sekolah'];
$nohp = $_POST['no_hp'];
$status = $_POST['status'];

mysqli_query($conn,"UPDATE siswa SET
nama='$nama',
asal_sekolah='$asal',
no_hp='$nohp',
status='$status'
WHERE id_siswa='$id'");

header("location:dashboard.php");

?>