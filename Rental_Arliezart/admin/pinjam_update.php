<?php
include '../koneksi.php';

$pinjam_id = $_POST['pinjam_id'];
$tgl_pinjam = $_POST['tgl_pinjam'];
$tgl_kembali = $_POST['tgl_kembali'];
$total_harga = $_POST['total_harga'];
$pinjam_status = $_POST['pinjam_status'];

mysqli_query($koneksi, "
    UPDATE pinjam SET
        tgl_pinjam = '$tgl_pinjam',
        tgl_kembali = '$tgl_kembali',
        total_harga = '$total_harga',
        pinjam_status = '$pinjam_status'
    WHERE pinjam_id = '$pinjam_id'
");

header("location:pinjam.php");
