<?php
include '../koneksi.php';
include 'header.php';

$id = $_GET['id'];

$data = mysqli_query($koneksi, "
    SELECT * FROM pinjam 
    WHERE pinjam_id = '$id'
");

$d = mysqli_fetch_assoc($data);
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Edit Data Pinjam</h4>
        </div>

        <div class="panel-body">
            <form action="pinjam_update.php" method="post">

                <input type="hidden" name="pinjam_id" value="<?= $d['pinjam_id']; ?>">

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control"
                           value="<?= $d['tgl_pinjam']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control"
                           value="<?= $d['tgl_kembali']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Total Harga</label>
                    <input type="number" name="total_harga" class="form-control"
                           value="<?= $d['total_harga']; ?>" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="pinjam_status" class="form-control" required>
                        <option value="2" <?= $d['pinjam_status']==2?'selected':''; ?>>Dipinjam</option>
                        <option value="0" <?= $d['pinjam_status']==0?'selected':''; ?>>Selesai</option>
                    </select>
                </div>

                <input type="submit" value="Update" class="btn btn-primary">
                <a href="pinjam.php" class="btn btn-secondary">Kembali</a>

            </form>
        </div>
    </div>
</div>
