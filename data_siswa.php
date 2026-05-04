<?php
include 'koneksi.php';

// ambil input pencarian
$cari = isset($_GET['cari']) ? $_GET['cari'] : '';

// query
if ($cari != '') {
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

    <?php include 'sidebar.php'; ?>

    <div class="content">

        <?php 
        $judul = "Data Siswa";
        include 'header.php';
        
        ?>


    <!-- CARD -->
    <div class="card">

        <!-- SEARCH -->
        <div class="top-bar-flex">

        <form method="GET" class="search-box">
    <input type="text" name="cari" placeholder="Cari nama siswa..." 
           value="<?= $cari; ?>">
    <button type="submit">Cari</button>
                <a href="index.php" class="btn-reset">Hapus</a>
            </form>

            <a href="tambah.php" class="btn-tambah">+ Tambah Data</a>
        </div>

        <!-- TABLE -->
        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>

           <?php 
$no = 1;
while ($d = mysqli_fetch_array($data)) {
?>
<tr>
    <td><?= $no++; ?></td>
    <td><?= $d['nama']; ?></td>
    <td><?= $d['kelas']; ?></td>
    <td><?= $d['alamat']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id']; ?>">Edit</a>
<a href="#" onclick="confirmHapus(<?= $d['id']; ?>)">Hapus</a>    </td>
</tr>
<?php } ?>
        </table>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function confirmHapus(id) {
    Swal.fire({
        title: 'Yakin?',
        text: "Data akan dihapus!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Hapus',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "hapus.php?id=" + id;
        }
    });
}
</script>
</body>
</html>