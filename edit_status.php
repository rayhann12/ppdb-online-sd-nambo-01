<?php
session_start();
include "../config/koneksi.php";

// Validasi id ada
if (!isset($_GET['id'])) {
    header("location:dashboard.php");
    exit;
}

$id = $_GET['id'];

// Gunakan prepared statement (aman dari SQL injection)
$stmt = mysqli_prepare($conn, "SELECT * FROM siswa WHERE id_siswa=?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$d = mysqli_fetch_array($result);

if (!$d) {
    header("location:dashboard.php");
    exit;
}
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

                <!-- ✅ WAJIB ADA: hidden field id_siswa -->
                <input type="hidden" name="id_siswa" value="<?php echo $d['id_siswa']; ?>">

                <div class="mb-3">
                    <label>Nama</label>
                    <input type="text" name="nama" class="form-control" 
                           value="<?php echo htmlspecialchars($d['nama']); ?>" required>
                </div>

                <div class="mb-3">
                    <label>Asal Sekolah</label>
                    <input type="text" name="asal_sekolah" class="form-control" 
                           value="<?php echo htmlspecialchars($d['asal_sekolah']); ?>" required>
                </div>

                <div class="mb-3">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control" 
                           value="<?php echo htmlspecialchars($d['no_hp']); ?>">
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="Menunggu" <?php if($d['status']=="Menunggu") echo "selected"; ?>>
                            Menunggu
                        </option>
                        <option value="Diterima" <?php if($d['status']=="Diterima") echo "selected"; ?>>
                            Diterima
                        </option>
                    </select>
                </div>

                <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-success">Update Data</button>

            </form>
        </div>
    </div>
</div>

</body>
</html>