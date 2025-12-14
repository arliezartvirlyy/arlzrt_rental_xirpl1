<?php
include '../koneksi.php';
include 'header.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "
    SELECT 
        p.*,
        u.user_nama,
        k.kendaraan_nama
    FROM pinjam p
    LEFT JOIN user u ON p.user_id = u.user_id
    LEFT JOIN kendaraan k ON p.kendaraan_nomor = k.kendaraan_nomor
    WHERE p.pinjam_id = '$id'
");

$d = mysqli_fetch_assoc($data);
?>

<div class="container">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Edit Pinjam</h4>
        </div>
        <div class="panel-body">

            <form method="post" action="pinjam_update.php">
                <input type="hidden" name="pinjam_id" value="<?= $d['pinjam_id']; ?>">

                <div class="form-group">
                    <label>Nama User</label>
                    <input type="text" class="form-control" value="<?= $d['user_nama']; ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Kendaraan</label>
                    <input type="text" class="form-control" value="<?= $d['kendaraan_nama']; ?>" readonly>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control"
                           value="<?= $d['tgl_kembali']; ?>" required>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="pinjam.php" class="btn btn-default">Kembali</a>
            </form>

        </div>
    </div>
</div>
