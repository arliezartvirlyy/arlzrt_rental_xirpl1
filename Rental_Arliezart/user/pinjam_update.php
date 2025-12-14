<?php
include '../koneksi.php';

$id = $_POST['pinjam_id'];
$tgl_kembali = $_POST['tgl_kembali'];

/* status otomatis jadi READY / SELESAI */
mysqli_query($koneksi, "
    UPDATE pinjam SET
        tgl_kembali = '$tgl_kembali',
        pinjam_status = 1
    WHERE pinjam_id = '$id'
");

header("location:pinjam.php");
