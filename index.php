<?php
include 'koneksi.php';
if (isset($_GET['cari'])) {
    $cari = $_GET['cari'];
    $data = mysqli_query($conn, "SELECT * FROM siswa WHERE nama LIKE '%$cari%'");
} else {
    $data = mysqli_query($conn, "SELECT * FROM siswa");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>siswaApp</h2>
        <a href="#">Dashboard</a>
<a href="index.php">Data Siswa</a>
<a href="tambah.php">Tambah Data</a>
    </div>

    <!-- Content -->
    <div class="content">
        <h2>Data Siswa</h2>
        <form method="GET">
    <input type="text" name="cari" placeholder="Cari nama siswa...">
    <button type="submit" class="btn">Cari</button>
    <a href="index.php" class="btn">Reset</a>
</form>

<br>
<a href="tambah.php" class="btn">+ Tambah Data</a>

<br><br>

<table>
    <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Kelas</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>

    <?php $no = 1; ?>
    <?php while($row = mysqli_fetch_assoc($data)) : ?>
    <tr>
        <td><?= $no++; ?></td>
        <td><?= $row['nama']; ?></td>
        <td><?= $row['kelas']; ?></td>
        <td><?= $row['alamat']; ?></td>
        <td class="aksi">
            <a href="edit.php?id=<?= $row['id']; ?>" class="edit">Edit</a>
            <a href="hapus.php?id=<?= $row['id']; ?>" 
               class="hapus"
               onclick="return confirm('Yakin?')">Hapus</a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
    </div>

</div>

</body>
</html>