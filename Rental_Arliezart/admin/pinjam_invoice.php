<!DOCTYPE html>
<html>
<head>
    <title>Invoice Rental Kendaraan</title>
    <link rel="stylesheet" type="text/css" href="../asset/css/bootstrap.css">
    <script type="text/javascript" src="../asset/js/jquery.js"></script>
    <script type="text/javascript" src="../asset/js/bootstrap.js"></script>
</head>
<body>

<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
    exit;
}

include '../koneksi.php';

if (!isset($_GET['id'])) {
    echo "ID pinjam tidak ditemukan";
    exit;
}

$id = $_GET['id'];

$pinjam = mysqli_query($koneksi, "
    SELECT 
        p.*,
        u.user_nama,
        u.user_alamat,
        k.kendaraan_nama,
        k.kendaraan_tipe,
        k.kendaraan_nomor
    FROM pinjam p
    JOIN user u ON p.user_id = u.user_id
    JOIN kendaraan k ON p.kendaraan_nomor = k.kendaraan_nomor
    WHERE p.pinjam_id = '$id'
");

if (!$pinjam) {
    echo mysqli_error($koneksi);
    exit;
}

$p = mysqli_fetch_assoc($pinjam);
if (!$p) {
    echo "Data tidak ditemukan";
    exit;
}
?>

<div class="col-md-10 col-md-offset-1">

    <center>
        <h2>RENTAL KENDARAAN</h2>
        <h4>Nota Peminjaman</h4>
    </center>

    <a href="pinjam_invoice.php?id=<?= $id ?>&print=true"
       onclick="window.print()"
       class="btn btn-primary pull-right">
        <span class="glyphicon glyphicon-print"></span> Cetak
    </a>

    <br><br>

    <table class="table">
        <tr>
            <th width="25%">No. Invoice</th>
            <th>:</th>
            <th>INV-<?= $p['pinjam_id']; ?></th>
        </tr>
        <tr>
            <th>Tanggal Pinjam</th>
            <th>:</th>
            <th><?= $p['tgl_pinjam']; ?></th>
        </tr>
        <tr>
            <th>Tanggal Kembali</th>
            <th>:</th>
            <th><?= $p['tgl_kembali']; ?></th>
        </tr>
        <tr>
            <th>Nama Penyewa</th>
            <th>:</th>
            <th><?= $p['user_nama']; ?></th>
        </tr>
        <tr>
            <th>Alamat</th>
            <th>:</th>
            <th><?= $p['user_alamat']; ?></th>
        </tr>
        <tr>
            <th>Kendaraan</th>
            <th>:</th>
            <th><?= $p['kendaraan_nama'] . " - " . $p['kendaraan_tipe']; ?></th>
        </tr>
        <tr>
            <th>No Polisi</th>
            <th>:</th>
            <th><?= $p['kendaraan_nomor']; ?></th>
        </tr>
        <tr>
            <th>Status</th>
            <th>:</th>
            <th>
                <?php
                if ($p['pinjam_status'] == 1) {
                    echo "<span class='label label-success'>DIPINJAM</span>";
                } else {
                    echo "<span class='label label-default'>SELESAI</span>";
                }
                ?>
            </th>
        </tr>
        <tr>
            <th>Total Harga</th>
            <th>:</th>
            <th><?= "Rp. " . number_format($p['total_harga']); ?></th>
        </tr>
    </table>

    <br>
    <p class="text-center"><i>Terima kasih telah menggunakan jasa rental kami</i></p>

</div>

</body>
</html>
