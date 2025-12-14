<?php
include '../koneksi.php';
include 'header.php';
?>

<div class="container">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Pinjam Kendaraan</h4>
        </div>
        <div class="panel-body">

            <form method="post" action="pinjam_tambah_act.php">

                <div class="form-group">
                    <label>User</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">-- Pilih User --</option>
                        <?php
                        $u = mysqli_query($koneksi, "SELECT * FROM user");
                        while ($us = mysqli_fetch_assoc($u)) {
                        ?>
                            <option value="<?= $us['user_id']; ?>">
                                <?= $us['user_nama']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Kendaraan (READY)</label>
                    <select name="kendaraan_nomor" class="form-control" required>
                        <option value="">-- Pilih Kendaraan --</option>
                        <?php
                        $k = mysqli_query($koneksi, "
                            SELECT * FROM kendaraan
                            WHERE kendaraan_nomor NOT IN (
                                SELECT kendaraan_nomor FROM pinjam WHERE pinjam_status = 2
                            )
                        ");
                        while ($kr = mysqli_fetch_assoc($k)) {
                        ?>
                            <option value="<?= $kr['kendaraan_nomor']; ?>">
                                <?= $kr['kendaraan_nama']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control" required>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="pinjam.php" class="btn btn-default">Kembali</a>
            </form>

        </div>
    </div>
</div>
