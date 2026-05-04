<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO siswa VALUES (NULL, '$nama', '$kelas', '$alamat')");

    header("Location: data_siswa.php");
}
?>
<div class="container">

<?php include 'sidebar.php'; ?>

<div class="content">

<?php 
$judul = "Tambah Data";
include 'header.php'; 
?>
<div class="content">
    <div class="card-tambah">
        <h2>Tambah Data Siswa</h2>

        <form method="POST">

            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn-simpan">Simpan</button>
            <a href="data_siswa.php" class="btn-kembali">Kembali</a>

        </form>
    </div>
</div>