<?php
include 'koneksi.php';

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM siswa WHERE id='$id'");

// kembali ke halaman utama
header("location:data_siswa.php");
?>