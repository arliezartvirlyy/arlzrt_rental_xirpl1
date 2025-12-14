<?php
include '../koneksi.php';

$user_id = $_POST['user_id'];
$kendaraan_nomor = $_POST['kendaraan_nomor'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];
$total_harga = $_POST['total_harga'];

$status = 1; // 1 = DIPINJAM

mysqli_query($koneksi, "
    INSERT INTO pinjam 
    (user_id, kendaraan_nomor, tgl_pinjam, tgl_kembali, total_harga, pinjam_status)
    VALUES 
    ('$user_id', '$kendaraan_nomor', '$tgl_pinjam', '$tgl_kembali', '$total_harga', '$status')
");

header("location:pinjam.php");
