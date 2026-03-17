<?php
include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM siswa WHERE id_siswa='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Pengumuman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow text-center">

<div class="card-header bg-primary text-white">
<h4>Pengumuman Hasil PPDB</h4>
</div>

<div class="card-body">

<h3><?php echo $d['nama']; ?></h3>

<?php
if($d['status']=="Diterima"){
?>

<div class="alert alert-success">
<h4>🎉 SELAMAT!</h4>
<p>Anda dinyatakan <b>DITERIMA</b></p>
</div>

<?php } else { ?>

<div class="alert alert-warning">
<h4>⏳ MOHON MENUNGGU</h4>
<p>Data Anda masih dalam proses seleksi</p>
</div>

<?php } ?>

<a href="bukti.php?id=<?php echo $d['id_siswa']; ?>" class="btn btn-secondary">
Kembali ke Bukti
</a>

</div>

</div>

</div>

</body>
</html>