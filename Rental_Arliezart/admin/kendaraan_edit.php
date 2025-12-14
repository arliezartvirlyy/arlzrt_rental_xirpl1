<?php
include 'header.php';
include '../koneksi.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "SELECT * FROM kendaraan WHERE kendaraan_nomor='$id'");
$d = mysqli_fetch_assoc($data);
?>

<div class="container">

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Edit Kendaraan</h4>
        </div>
        <div class="panel-body">

            <form method="post" action="kendaraan_update.php">

                <input type="hidden" name="kendaraan_nomor" value="<?= $d['kendaraan_nomor']; ?>">

                <div class="form-group">
                    <label>Nama Kendaraan</label>
                    <input type="text" name="kendaraan_nama" class="form-control"
                           value="<?= $d['kendaraan_nama']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Tipe Kendaraan</label>
                    <input type="text" name="kendaraan_tipe" class="form-control"
                           value="<?= $d['kendaraan_tipe']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Harga Per Hari</label>
                    <input type="number" name="kendaraan_harga_perhari" class="form-control"
                           value="<?= $d['kendaraan_harga_perhari']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Gambar (nama file)</label>
                    <input type="text" name="kendaraan_gambar" class="form-control"
                           value="<?= $d['kendaraan_gambar']; ?>">
                    <small>Contoh: avanzaa.jpg</small>
                </div>

                <button type="submit" class="btn btn-primary">Update</button>
                <a href="kendaraan.php" class="btn btn-default">Kembali</a>

            </form>

        </div>
    </div>

</div>
