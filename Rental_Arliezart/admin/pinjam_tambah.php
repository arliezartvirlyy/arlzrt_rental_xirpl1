<?php 
include 'header.php'; 
include '../koneksi.php'; 
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Tambah Aktivasi Rental</h4>
        </div>
        <div class="panel-body">
            <div class="col-md-8 col-md-offset-2">
                <a href="pinjam.php" class="btn btn-sm btn-info pull-right">Kembali</a>
                <br><br>

                <form method="POST" action="pinjam_aksi.php">

                    <div class="form-group">
                        <label>Nama User</label>
                        <select class="form-control" name="user_id" required>
                            <option value="">- Pilih User -</option>
                            <?php 
                            $data = mysqli_query($koneksi,"SELECT * FROM user");
                            while ($d = mysqli_fetch_assoc($data)) {
                            ?>
                                <option value="<?= $d['user_id']; ?>">
                                    <?= $d['user_nama']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Kendaraan</label>
                        <select class="form-control" name="kendaraan_nomor" required>
                            <option value="">- Pilih Kendaraan -</option>
                            <?php 
                            $data = mysqli_query($koneksi,"SELECT * FROM kendaraan");
                            while ($d = mysqli_fetch_assoc($data)) {
                            ?>
                                <option value="<?= $d['kendaraan_nomor']; ?>">
                                    <?= $d['kendaraan_nama']." - ".$d['kendaraan_tipe']; ?>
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

                    <input type="submit" class="btn btn-primary" value="Pinjam">
                </form>

            </div>
        </div>
    </div>
</div>