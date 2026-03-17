<?php
include "config/koneksi.php";

/* ambil data dari form */
$nama = $_POST['nama'];
$tempat_lahir = $_POST['tempat_lahir'];
$tanggal_lahir = $_POST['tanggal_lahir'];
$jenis_kelamin = $_POST['jenis_kelamin'];
$agama = $_POST['agama'];
$alamat = $_POST['alamat'];
$rt = $_POST['rt'];
$rw = $_POST['rw'];
$kelurahan = $_POST['kelurahan'];
$kota = $_POST['kota'];
$kode_pos = $_POST['kode_pos'];
$asal_sekolah = $_POST['asal_sekolah'];
$no_hp = $_POST['no_hp'];
$email = $_POST['email'];

/* upload foto */
$foto = $_FILES['foto']['name'];
$tmp = $_FILES['foto']['tmp_name'];

/* buat nama unik biar tidak bentrok */
$foto_baru = time() . "_" . $foto;

/* pindahkan ke folder upload */
move_uploaded_file($tmp, "upload/" . $foto_baru);

/* simpan ke database */
mysqli_query($conn,"INSERT INTO siswa 
(nama,tempat_lahir,tanggal_lahir,jenis_kelamin,agama,alamat,rt,rw,kelurahan,kota,kode_pos,asal_sekolah,no_hp,email,foto,status)

VALUES
('$nama','$tempat_lahir','$tanggal_lahir','$jenis_kelamin','$agama','$alamat','$rt','$rw','$kelurahan','$kota','$kode_pos','$asal_sekolah','$no_hp','$email','$foto_baru','Menunggu')");

/* redirect */
$id = mysqli_insert_id($conn);

echo "<script>
alert('Pendaftaran berhasil');
location='bukti.php?id=$id';
</script>";
?>