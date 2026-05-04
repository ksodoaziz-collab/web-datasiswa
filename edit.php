<?php
include 'koneksi.php';

$id = isset($_GET['id']) ? $_GET['id'] : 0;
$data = mysqli_query($conn, "SELECT * FROM siswa WHERE id=$id");
$row = mysqli_fetch_assoc($data);

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $alamat = $_POST['alamat'];

    mysqli_query($conn, "UPDATE siswa SET 
        nama='$nama',
        kelas='$kelas',
        alamat='$alamat'
        WHERE id=$id
    ");

    header("Location: data_siswa.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Siswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

<?php include 'sidebar.php'; ?>

<div class="content">

<?php 
$judul = "Edit Data";
include 'header.php'; 
?>
<div class="content">
    <div class="card-edit">
        <h2>Edit Data Siswa</h2>

        <form method="POST">
            
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" value="<?= $row['nama']; ?>" required>
            </div>

            <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" value="<?= $row['kelas']; ?>" required>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" required><?= $row['alamat']; ?></textarea>
            </div>

<button type="submit" name="submit" class="btn-update">Update</button>
<a href="index.php" class="btn-kembali">Kembali</a>
        </form>
    </div>
</div>

</body>
</html>