<?php
session_start();

if(!isset($_SESSION['login'])){
header("location:../login.php");
exit;
}

include "../config/koneksi.php";

/* SEARCH */
$keyword = "";

if(isset($_GET['search'])){
    $keyword = $_GET['search'];
    $data = mysqli_query($conn,"SELECT * FROM siswa WHERE nama LIKE '%$keyword%'");
}else{
    $data = mysqli_query($conn,"SELECT * FROM siswa");
}

/* STATISTIK */
$total = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM siswa"));
$diterima = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM siswa WHERE status='Diterima'"));
$menunggu = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM siswa WHERE status='Menunggu'"));
?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body class="bg-light">

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-primary">
<div class="container">

<span class="navbar-brand">Dashboard Admin PPDB</span>

<a href="../logout.php" class="btn btn-light">
Logout
</a>

</div>
</nav>

<div class="container mt-4">

<h3 class="mb-4">Dashboard PPDB</h3>

<!-- CARD STATISTIK -->

<div class="row mb-4">

<div class="col-md-4">
<div class="card text-white bg-primary shadow">
<div class="card-body text-center">
<h5>Total Pendaftar</h5>
<h3><?php echo $total; ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-white bg-success shadow">
<div class="card-body text-center">
<h5>Diterima</h5>
<h3><?php echo $diterima; ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card text-dark bg-warning shadow">
<div class="card-body text-center">
<h5>Menunggu</h5>
<h3><?php echo $menunggu; ?></h3>
</div>
</div>
</div>

</div>


<!-- GRAFIK -->

<div class="card shadow mb-4">

<div class="card-body">

<h5>Statistik Pendaftaran</h5>

<canvas id="grafik"></canvas>

</div>

</div>


<!-- SEARCH -->

<form method="GET" class="mb-3">

<div class="input-group">

<input type="text" name="search" class="form-control" placeholder="Cari nama siswa..." value="<?php echo $keyword; ?>">

<button class="btn btn-primary">
Search
</button>

<a href="dashboard.php" class="btn btn-secondary">
Reset
</a>

</div>

</form>


<!-- TABEL SISWA -->

<div class="card shadow">

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark text-center">

<tr>
<th>No</th>
<th>Nama</th>
<th>Asal Sekolah</th>
<th>Status</th>
<th>Aksi</th>
</tr>

</thead>

<tbody>

<?php
$no=1;

while($d=mysqli_fetch_array($data)){
?>

<tr>

<td class="text-center"><?php echo $no++; ?></td>

<td><?php echo $d['nama']; ?></td>

<td><?php echo $d['asal_sekolah']; ?></td>

<td class="text-center">

<?php
if($d['status']=="Diterima"){
echo "<span class='badge bg-success'>Diterima</span>";
}else{
echo "<span class='badge bg-warning text-dark'>Menunggu</span>";
}
?>

</td>

<td class="text-center">

<a href="edit_status.php?id=<?php echo $d['id_siswa']; ?>" 
class="btn btn-success btn-sm">
Terima
</a>

<a href="edit_siswa.php?id=<?php echo $d['id_siswa']; ?>" 
class="btn btn-warning btn-sm">
Edit
</a>

<a href="hapus_siswa.php?id=<?php echo $d['id_siswa']; ?>" 
class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
Hapus
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</div>

</div>


<script>

var ctx = document.getElementById('grafik');

new Chart(ctx,{

type:'bar',

data:{
labels:['Total','Diterima','Menunggu'],

datasets:[{
label:'Statistik PPDB',

data:[
<?php echo $total; ?>,
<?php echo $diterima; ?>,
<?php echo $menunggu; ?>
],

borderWidth:1
}]
},

options:{
responsive:true
}

});

</script>

</body>
</html>