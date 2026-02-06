<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">

    <style>
        body {
            background-color: #f4f7f5;
        }

        h3 {
            color: #4a6b5f;
            font-weight: bold;
        }

        /* Form */
        .form-control {
            border: 1px solid #9db8a0;
        }

        .btn-primary {
            background-color: #7da89b;
            border-color: #7da89b;
        }

        .btn-primary:hover {
            background-color: #6a9689;
            border-color: #6a9689;
        }

        .btn-kembali {
            background-color: #b7cfc5;
            border-color: #b7cfc5;
            color: #2f4f45;
        }

        .btn-kembali:hover {
            background-color: #a5c2b7;
        }

        /* Table */
        table {
            background-color: #ffffff;
        }

        thead th {
            background-color: #7da89b;
            color: #ffffff;
            text-align: center;
        }

        td {
            vertical-align: middle !important;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* Periode row */
        .periode {
            background-color: #dbe8e2 !important;
            color: #355f52;
            font-weight: bold;
            text-align: center;
        }

        /* Total row */
        .total-row {
            background-color: #c9ded6;
            font-weight: bold;
            color: #2f4f45;
        }
    </style>
</head>

<body>

<?php
session_start();
if ($_SESSION['status'] != "login") {
    header("location:../index.php?pesan=belum_login");
}
include '../koneksi.php';
?>

<div class="container">

    <h3 class="text-center">LAPORAN PENJUALAN</h3>
    <hr>

    <!-- Form filter tanggal -->
    <form method="get" class="form-inline text-center">
        <label>Dari</label>
        <input type="date" name="dari" class="form-control" required>
        <label>Sampai</label>
        <input type="date" name="sampai" class="form-control" required>
        <input type="submit" value="Tampilkan" class="btn btn-primary">
        <a href="index.php" class="btn btn-kembali">Kembali</a>
    </form>

    <br>

    <table class="table table-bordered table-striped">
        <thead>

            <?php if (isset($_GET['dari']) && isset($_GET['sampai'])) { ?>
            <tr>
                <th colspan="6" class="periode">
                    Periode Laporan :
                    <?= date('d-m-Y', strtotime($_GET['dari'])); ?>
                    s/d
                    <?= date('d-m-Y', strtotime($_GET['sampai'])); ?>
                </th>
            </tr>
            <?php } ?>

            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="20%">No Invoice</th>
                <th>Nama Barang</th>
                <th width="15%">Kasir</th>
                <th width="15%">Total</th>
            </tr>
        </thead>

        <tbody>
        <?php
        if (isset($_GET['dari']) && isset($_GET['sampai'])) {

            $dari   = $_GET['dari'];
            $sampai = $_GET['sampai'];

            $no = 1;
            $total_semua = 0;

            $data = mysqli_query($koneksi,"
                SELECT 
                    penjualan.*,
                    barang.nama_barang,
                    user.user_nama
                FROM penjualan
                JOIN barang ON penjualan.id_barang = barang.id_barang
                JOIN user ON penjualan.user_id = user.user_id
                WHERE penjualan.tgl_jual BETWEEN '$dari' AND '$sampai'
                ORDER BY penjualan.tgl_jual ASC
            ");

            while ($d = mysqli_fetch_array($data)) {
                $total_semua += $d['total_harga'];
        ?>
            <tr>
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($d['tgl_jual'])); ?></td>
                <td class="text-center">INV-<?= $d['id_jual']; ?></td>
                <td><?= $d['nama_barang']; ?></td>
                <td class="text-center"><?= $d['user_nama']; ?></td>
                <td class="text-right">Rp <?= number_format($d['total_harga']); ?></td>
            </tr>
        <?php } ?>

            <tr class="total-row">
                <td colspan="5" class="text-right">TOTAL PENJUALAN</td>
                <td class="text-right">Rp <?= number_format($total_semua); ?></td>
            </tr>

        <?php } ?>
        </tbody>
    </table>

</div>

</body>
</html>
