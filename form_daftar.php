<?php include "template/header.php"; ?>

<div class="container mt-5">

<div class="card shadow">

<div class="card-header bg-danger text-white">
<h4 class="mb-0">Formulir Penerimaan Peserta Didik Baru 2026</h4>
</div>

<div class="card-body">

<form method="post" action="simpan_daftar.php" enctype="multipart/form-data">

<!-- NAMA -->
<div class="mb-3">
<label class="form-label">Nama Lengkap</label>
<input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Lengkap" required>
</div>

<!-- TEMPAT LAHIR -->
<div class="mb-3">
<label class="form-label">Tempat Lahir</label>
<input type="text" name="tempat_lahir" class="form-control" placeholder="Contoh: Jakarta" required>
</div>

<!-- TANGGAL LAHIR -->
<div class="mb-3">
<label class="form-label">Tanggal Lahir</label>
<input type="date" name="tanggal_lahir" class="form-control" required>
</div>

<!-- JENIS KELAMIN -->
<div class="mb-3">
<label class="form-label">Jenis Kelamin</label>
<select name="jenis_kelamin" class="form-select" required>
<option value="">Pilih Jenis Kelamin</option>
<option value="Laki-laki">Laki-laki</option>
<option value="Perempuan">Perempuan</option>
</select>
</div>

<!-- AGAMA -->
<div class="mb-3">
<label class="form-label">Agama</label>
<select name="agama" class="form-select" required>
<option value="">Pilih Agama</option>
<option value="Islam">Islam</option>
<option value="Kristen">Kristen</option>
<option value="Katholik">Katholik</option>
<option value="Hindu">Hindu</option>
<option value="Buddha">Buddha</option>
<option value="Konghucu">Konghucu</option>
</select>
</div>

<!-- ALAMAT -->
<div class="mb-3">
<label class="form-label">Alamat Lengkap</label>
<textarea name="alamat" class="form-control" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
</div>

<!-- RT RW -->
<div class="row">

<div class="col-md-6 mb-3">
<label class="form-label">RT</label>
<input type="text" name="rt" class="form-control" placeholder="Contoh: 01">
</div>

<div class="col-md-6 mb-3">
<label class="form-label">RW</label>
<input type="text" name="rw" class="form-control" placeholder="Contoh: 05">
</div>

</div>

<!-- KELURAHAN -->
<div class="mb-3">
<label class="form-label">Kelurahan / Desa</label>
<input type="text" name="kelurahan" class="form-control">
</div>

<!-- KOTA -->
<div class="mb-3">
<label class="form-label">Kota / Kabupaten</label>
<input type="text" name="kota" class="form-control">
</div>

<!-- KODE POS -->
<div class="mb-3">
<label class="form-label">Kode Pos</label>
<input type="text" name="kode_pos" class="form-control">
</div>

<!-- ASAL SEKOLAH -->
<div class="mb-3">
<label class="form-label">Asal Sekolah</label>
<input type="text" name="asal_sekolah" class="form-control" required>
</div>

<!-- NO HP -->
<div class="mb-3">
<label class="form-label">No HP</label>
<input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
</div>

<!-- EMAIL -->
<div class="mb-3">
<label class="form-label">Email Pribadi</label>
<input type="email" name="email" class="form-control">
</div>

<!-- Foto -->
<div class="mb-3">
<label>Upload Foto</label>
<input type="file" name="foto" class="form-control" required>
</div>

<!-- BUTTON -->
<div class="mt-4">

<button type="submit" class="btn btn-success">
Daftar Sekarang
</button>



</div>

</form>

</div>

</div>

</div>

<?php include "template/footer.php"; ?>