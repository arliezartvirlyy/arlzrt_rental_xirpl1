<?php
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "
    SELECT 
        p.*,
        u.user_nama,
        u.user_alamat,
        k.kendaraan_nama,
        k.kendaraan_tipe,
        k.kendaraan_harga_perhari
    FROM pinjam p
    LEFT JOIN user u ON p.user_id = u.user_id
    LEFT JOIN kendaraan k ON p.kendaraan_nomor = k.kendaraan_nomor
    WHERE p.pinjam_id = '$id'
");

$d = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Invoice Rental</title>
    <link rel="stylesheet" href="../asset/css/bootstrap.css">
</head>
<body onload="window.print()">

<div class="container">
    <h3 class="text-center">INVOICE RENTAL KENDARAAN</h3>
    <hr>

    <table class="table">
        <tr><th>Nama User</th><td><?= $d['user_nama']; ?></td></tr>
        <tr><th>Alamat</th><td><?= $d['user_alamat']; ?></td></tr>
        <tr><th>Kendaraan</th><td><?= $d['kendaraan_nama']; ?> - <?= $d['kendaraan_tipe']; ?></td></tr>
        <tr><th>Tanggal Pinjam</th><td><?= $d['tgl_pinjam']; ?></td></tr>
        <tr><th>Tanggal Kembali</th><td><?= $d['tgl_kembali']; ?></td></tr>
        <tr><th>Harga / Hari</th><td>Rp <?= number_format($d['kendaraan_harga_perhari']); ?></td></tr>
        <tr class="info">
            <th>Total Harga</th>
            <th>Rp <?= number_format($d['total_harga']); ?></th>
        </tr>
    </table>

    <p class="text-center">Terima kasih telah menggunakan jasa kami.</p>
</div>

</body>
</html>
