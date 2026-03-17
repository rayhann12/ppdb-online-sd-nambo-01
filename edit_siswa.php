<?php
session_start();
include "../config/koneksi.php";

$id = $_GET['id'];

$data = mysqli_query($conn,"SELECT * FROM siswa WHERE id_siswa='$id'");
$d = mysqli_fetch_array($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Data Siswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-warning">
<h4>Edit Data Siswa</h4>
</div>

<div class="card-body">

<form method="POST" action="update_siswa.php">

<input type="hidden" name="id_siswa" value="<?php echo $d['id_siswa']; ?>">

<div class="mb-3">
<label>Nama</label>
<input type="text" name="nama" class="form-control" value="<?php echo $d['nama']; ?>">
</div>

<div class="mb-3">
<label>Asal Sekolah</label>
<input type="text" name="asal_sekolah" class="form-control" value="<?php echo $d['asal_sekolah']; ?>">
</div>

<div class="mb-3">
<label>No HP</label>
<input type="text" name="no_hp" class="form-control" value="<?php echo $d['no_hp']; ?>">
</div>



<button type="submit" class="btn btn-success">
Update Data
</button>

<a href="dashboard.php" class="btn btn-secondary">
Kembali
</a>

</form>

</div>

</div>

</div>

</body>
</html>