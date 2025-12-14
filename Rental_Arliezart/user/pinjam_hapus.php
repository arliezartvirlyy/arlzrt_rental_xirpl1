<?php
include '../koneksi.php';

$id = $_GET['id'];

/* hanya boleh hapus jika status READY */
$cek = mysqli_query($koneksi, "
    SELECT pinjam_status FROM pinjam WHERE pinjam_id = '$id'
");
$d = mysqli_fetch_assoc($cek);

if ($d['pinjam_status'] == 1) {
    mysqli_query($koneksi, "DELETE FROM pinjam WHERE pinjam_id = '$id'");
}

header("location:pinjam.php");
