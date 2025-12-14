<?php
include '../koneksi.php';

$user = $_POST['user_id'];
$kendaraan = $_POST['kendaraan_nomor'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];

$q = mysqli_query($koneksi, "
    SELECT kendaraan_harga_perhari 
    FROM kendaraan 
    WHERE kendaraan_nomor='$kendaraan'
");
$k = mysqli_fetch_assoc($q);

$hari = (strtotime($tgl_kembali) - strtotime($tgl_pinjam)) / (60 * 60 * 24);
$total = $hari * $k['kendaraan_harga_perhari'];

mysqli_query($koneksi, "
    INSERT INTO pinjam
    (user_id, kendaraan_nomor, tgl_pinjam, tgl_kembali, total_harga, pinjam_status)
    VALUES
    ('$user', '$kendaraan', '$tgl_pinjam', '$tgl_kembali', '$total', 2)
");

header("location:pinjam.php");
