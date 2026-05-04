<?php
include 'koneksi.php';

// Hitung jumlah siswa
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM siswa");
$data = mysqli_fetch_assoc($result);
$total_siswa = $data['total'];
// Ambil data jumlah siswa per kelas
$query = mysqli_query($conn, "SELECT kelas, COUNT(*) as jumlah FROM siswa GROUP BY kelas");

$kelas = [];
$jumlah = [];

while ($row = mysqli_fetch_assoc($query)) {
    $kelas[] = $row['kelas'];
    $jumlah[] = $row['jumlah'];
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
<link rel="stylesheet" href="/data-siswa/css/style.css?v=10">    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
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

    <!-- HEADER -->
    <div class="header">
        <div class="header-left">
            <h2>Dashboard</h2>
            <p><?php echo date('l, d M Y'); ?></p>
        </div>

        <div class="header-right">
    <i class="fa-solid fa-user"></i> Admin
</div>
    </div>
    <!-- CARD ATAS -->
    <div class="grid-4">

    <div class="card card-flex">
        <i class="fa-solid fa-users icon blue"></i>
        <div>
            <h4>Total Siswa</h4>
            <p class="angka"><?= $total_siswa; ?></p>
        </div>
    </div>

    <div class="card card-flex">
        <i class="fa-solid fa-school icon green"></i>
        <div>
            <h4>Total Kelas</h4>
            <p class="angka">1</p>
        </div>
    </div>

    <div class="card card-flex">
        <i class="fa-solid fa-user icon purple"></i>
        <div>
            <h4>Laki-laki</h4>
            <p class="angka">3</p>
        </div>
    </div>

    <div class="card card-flex">
        <i class="fa-solid fa-user icon red"></i>
        <div>
            <h4>Perempuan</h4>
            <p class="angka">0</p>
        </div>
    </div>

</div>
    <!-- BAGIAN BAWAH -->
    <div class="grid-2">

        <!-- GRAFIK -->
        <div class="card">
            <h3>Grafik Siswa per Kelas</h3>
            <div class="chart-container">
                <canvas id="grafikSiswa"></canvas>
            </div>
        </div>

        <!-- TABEL -->
        <div class="card">
            <h3>Data Siswa Terbaru</h3>
            <div class="chart-container">

            <table>
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($conn, "SELECT * FROM siswa LIMIT 5");
                while($row = mysqli_fetch_assoc($data)) :
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['nama']; ?></td>
                    <td><?= $row['kelas']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>

        </div>

    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('grafikSiswa');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($kelas); ?>,
        datasets: [{
            label: 'Jumlah Siswa',
            data: <?= json_encode($jumlah); ?>,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
            maintainAspectRatio: false, // ← tambahkan di sini

        scales: {
            y: {
                beginAtZero: true
            }
        }
    }
});
</script>

</body>
</html>
</body>
</html>