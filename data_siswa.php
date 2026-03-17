<?php
include "../config/koneksi.php";

$data = mysqli_query($conn,"SELECT * FROM siswa");
?>

<!DOCTYPE html>
<html>
<head>

<title>Data Calon Siswa SDN NAMBO</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-danger text-white">
<h4 class="mb-0">Data Calon Siswa Sekolah Dasar Negeri Nambo</h4>
</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">

<tr>
<th>No</th>
<th>Nama</th>
<th>Asal Sekolah</th>
<th>No HP</th>
</tr>

</thead>

<tbody>

<?php
$no=1;
while($d = mysqli_fetch_array($data)){
?>

<tr>

<td><?php echo $no++; ?></td>
<td><?php echo $d['nama']; ?></td>
<td><?php echo $d['asal_sekolah']; ?></td>
<td><?php echo $d['no_hp']; ?></td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

</body>
</html>