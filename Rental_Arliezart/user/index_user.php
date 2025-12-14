<?php
    include 'header.php';
    include '../koneksi.php';
?>

<div class="container">
    <div class="alert alert-info text-center">
        <h4 style="margin-bottom: 0px;"><b>Selamat Datang!</b> Sistem Informasi Rental Kendaraan</h4>
    </div>
    <div class="panel">
        <div class="panel-heading">
            <h4>Home</h4>
        </div>
        <div class="panel-body">
            <div class="row">
                <div class="col-md-3">
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-user"></i>
                                <span class="pull-right"> 
                                    <?php
                                        $user = mysqli_query($koneksi, "select * from pinjam");
                                        echo mysqli_num_rows($user);
                                    ?>
                                </span>
                            </h1>
                            Jumlah User
                        </div>
                    </div>
                </div>
                 <div class="col-md-3">
                    <div class="panel panel-success">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-ok-circle"></i>
                                <span class="pull-right"> 
                                    <?php
$q = mysqli_query($koneksi, "
    SELECT 
        (SELECT COUNT(*) FROM kendaraan) -
        (SELECT COUNT(DISTINCT kendaraan_nomor) FROM pinjam WHERE pinjam_status = 2)
    AS ready
");
$d = mysqli_fetch_assoc($q);
echo $d['ready'];
                                    ?>
                                </span>
                            </h1>
                            Kendaraan Ready
                        </div>
                    </div>
                </div>
                 <div class="col-md-3">
                    <div class="panel panel-warning">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-road"></i>
                                <span class="pull-right"> 
                                    <?php
                                        $proses = mysqli_query($koneksi, "select * from kendaraan");
                                        echo mysqli_num_rows($proses);
                                    ?>
                                </span>
                            </h1>
                            Jumlah Kendaraan
                        </div>
                    </div>
                </div>
                 <div class="col-md-3">
                    <div class="panel panel-danger">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-info-sign"></i>
                                <span class="pull-right"> 
                                    <?php
$q = mysqli_query($koneksi, "
    SELECT COUNT(DISTINCT kendaraan_nomor) AS total
    FROM pinjam
    WHERE pinjam_status = 2
");
$d = mysqli_fetch_assoc($q);
echo $d['total'];                                    ?>
                                </span>
                            </h1>
                            Kendaraan Dipinjam
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
    <div class="panel">
        <div class="panel-heading">
            <h4>Riwayat Aktivasi Terakhir</h4>
        </div>
        <div class="panel-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th width="1%">No</th>
                    <th>Nama User</th>
                    <th>Alamat</th>
                    <th>Status Pinjam</th>
                    <th>Nama Kendaraan</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                </tr>

                <?php
                $data = mysqli_query($koneksi, "
                    SELECT
                        u.user_nama,
                        u.user_alamat,
                        p.pinjam_status,
                        p.tgl_pinjam,
                        p.tgl_kembali,
                        k.kendaraan_nama
                    FROM pinjam p
                    LEFT JOIN user u ON p.user_id = u.user_id
                    LEFT JOIN kendaraan k ON p.kendaraan_nomor = k.kendaraan_nomor
                    ORDER BY p.pinjam_id DESC
                    LIMIT 10
                ");

                $no = 1;
                while ($d = mysqli_fetch_assoc($data)) {
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['user_nama']; ?></td>
                    <td><?= $d['user_alamat']; ?></td>
                    <td>
                        <?php
if ($d['pinjam_status'] == 2) {
    echo "<span class='label label-danger'>DIPINJAM</span>";
} else {
    echo "<span class='label label-success'>SELESAI</span>";
}                        ?>
                    </td>
                    <td><?= $d['kendaraan_nama']; ?></td>
                    <td><?= $d['tgl_pinjam']; ?></td>
                    <td><?= $d['tgl_kembali']; ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>
    </div>
</div>