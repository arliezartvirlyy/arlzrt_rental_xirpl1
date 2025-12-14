<?php
include 'header.php';
include '../koneksi.php';
?>

<div class="container">

    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Display</h4>
        </div>
        <div class="panel-body">
            <div class="row">
                <?php
                $g = mysqli_query($koneksi, "SELECT kendaraan_nama, kendaraan_gambar FROM kendaraan");
                while ($img = mysqli_fetch_assoc($g)) {

                    $gambar = empty($img['kendaraan_gambar'])
                        ? 'default.jpg'
                        : $img['kendaraan_gambar'];
                ?>
                    <div class="col-md-3 text-center">
                <img src="/Rental_Arliezart/asset/img/<?= $gambar; ?>"
                      class="img-thumbnail"
                          style="height:150px; width:250px; object-fit:cover;">
                             <p><?= $img['kendaraan_nama']; ?></p>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>

    <div class="panel">
        <div class="panel-heading">
            <h4>Data Kendaraan</h4>
        </div>

        <div class="panel-body">
            <a href="kendaraan_tambah.php" class="btn btn-sm btn-info pull-right">Tambah</a>
            <br><br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Plat</th>
                    <th>Tipe</th>
                    <th>Harga Perhari</th>
                    <th>Opsi</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi, "SELECT * FROM kendaraan");
                $no = 1;
                while ($d = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['kendaraan_nama']; ?></td>
                    <td><?= $d['kendaraan_nomor']; ?></td>
                    <td><?= $d['kendaraan_tipe']; ?></td>
                    <td>Rp <?= number_format($d['kendaraan_harga_perhari']); ?></td>
                    <td>
                        <a href="kendaraan_edit.php?id=<?= $d['kendaraan_nomor']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="kendaraan_hapus.php?id=<?= $d['kendaraan_nomor']; ?>"
                           onclick="return confirm('Yakin hapus?')"
                           class="btn btn-sm btn-danger">Hapus</a>
                    </td>
                </tr>
                <?php } ?>
            </table>

        </div>
    </div>
</div>
