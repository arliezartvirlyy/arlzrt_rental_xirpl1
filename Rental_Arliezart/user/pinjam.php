<?php
include '../koneksi.php';

if (!$koneksi) {
    die("Koneksi database gagal");
}

include 'header.php';
?>

<div class="container">
    <div class="panel">
        <div class="panel-heading">
            <h4>Aktivasi Rental</h4>
        </div>

        <div class="panel-body">
            <a href="pinjam_tambah.php" class="btn btn-sm btn-info pull-right">Pinjam</a>
            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">No</th>
                    <th>Nama User</th>
                    <th>Nama Kendaraan</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Total Harga</th>
                    <th>Status</th>
                    <th>Opsi</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi, "
                    SELECT 
                        p.pinjam_id,
                        u.user_nama,
                        k.kendaraan_nama,
                        k.kendaraan_tipe,
                        p.tgl_pinjam,
                        p.tgl_kembali,
                        p.total_harga,
                        p.pinjam_status
                    FROM pinjam p
                    LEFT JOIN user u ON p.user_id = u.user_id
                    LEFT JOIN kendaraan k ON p.kendaraan_nomor = k.kendaraan_nomor
                    ORDER BY p.pinjam_id DESC
                    LIMIT 10
                ");

                if (!$data) {
                    die("Query error: " . mysqli_error($koneksi));
                }

                $no = 1;
                while ($d = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['user_nama']; ?></td>
                    <td><?= $d['kendaraan_nama'] . " - " . $d['kendaraan_tipe']; ?></td>
                    <td><?= $d['tgl_pinjam']; ?></td>
                    <td><?= $d['tgl_kembali']; ?></td>
                    <td>Rp. <?= number_format($d['total_harga']); ?></td>
                    <td>
                        <?php
if ($d['pinjam_status'] == 2) {
    echo "<span class='label label-danger'>DIPINJAM</span>";
} else {
    echo "<span class='label label-success'>READY</span>";
}?>
                    </td>
                    <td>
                        <a href="pinjam_invoice.php?id=<?= $d['pinjam_id']; ?>" target="_blank" class="btn btn-sm btn-warning">Nota</a>
                        <a href="pinjam_edit.php?id=<?= $d['pinjam_id']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="pinjam_hapus.php?id=<?= $d['pinjam_id']; ?>" class="btn btn-sm btn-danger"
                           onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                    </td>
                </tr>
                <?php } ?>

            </table>
        </div>
    </div>
</div>