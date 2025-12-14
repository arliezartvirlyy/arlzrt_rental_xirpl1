<?php
include '../koneksi.php';

$nomor  = $_POST['kendaraan_nomor'];
$nama   = $_POST['kendaraan_nama'];
$tipe   = $_POST['kendaraan_tipe'];
$harga  = $_POST['kendaraan_harga_perhari'];
$gambar = $_POST['kendaraan_gambar'];

mysqli_query($koneksi, "UPDATE kendaraan SET
    kendaraan_nama='$nama',
    kendaraan_tipe='$tipe',
    kendaraan_harga_perhari='$harga',
    kendaraan_gambar='$gambar'
    WHERE kendaraan_nomor='$nomor'
");

header("location:kendaraan.php");
