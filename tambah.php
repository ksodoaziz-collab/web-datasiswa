<?php
include 'koneksi.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "INSERT INTO siswa VALUES (NULL, '$nama', '$kelas', '$alamat')");

    header("Location: index.php");
}
?>

<h2>Tambah Data Siswa</h2>

<form method="POST">
    <label>Nama:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Kelas:</label><br>
    <input type="text" name="kelas" required><br><br>

    <label>Alamat:</label><br>
    <textarea name="alamat" required></textarea><br><br>

    <button type="submit" name="submit">Simpan</button>
</form>

<br>
<a href="index.php">← Kembali</a>