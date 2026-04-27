<?php
include 'koneksi.php';

// Hitung jumlah siswa
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa");
$data = mysqli_fetch_assoc($result);
$total_siswa = $data['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Siswa App</h2>
        <a href="dashboard.php">Dashboard</a>
        <a href="index.php">Data Siswa</a>
        <a href="tambah.php">Tambah Data</a>
    </div>

    <!-- Content -->
    <div class="content">
    <h2>Dashboard</h2>

    <div style="display:flex; gap:20px;">
        <div class="card">
            <h3>Total Siswa</h3>
            <p><?= $total_siswa; ?></p>
        </div>

        <div class="card">
            <h3>Data Kelas</h3>
            <p>-</p>
        </div>
    </div>
</div>

</body>
</html>