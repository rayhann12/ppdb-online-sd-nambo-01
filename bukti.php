<?php
include "config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM siswa WHERE id_siswa='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>Bukti Pendaftaran</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-success text-white">
<h4>Bukti Pendaftaran PPDB</h4>
</div>

<div class="card-body">

<p><b>ID Pendaftaran:</b> <?php echo $d['id_siswa']; ?></p>
<p><b>Nama:</b> <?php echo $d['nama']; ?></p>
<p><b>Asal Sekolah:</b> <?php echo $d['asal_sekolah']; ?></p>

<p><b>Status:</b> 
<?php
if($d['status']=="Diterima"){
    echo "<span class='badge bg-success'>Diterima</span>";
}else{
    echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
}
?>
</p>

<img src="upload/<?php echo $d['foto']; ?>" width="150">




<a href="pengumuman.php?id=<?php echo $d['id_siswa']; ?>" class="btn btn-primary">
Lihat Pengumuman
</a>

</div>

</div>

</div>

</body>
</html>