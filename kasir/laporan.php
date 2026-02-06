<?php
include 'header.php';
include '../koneksi.php';
?>

<style>
    body {
        background: #fff5fa;
        font-family: Arial, sans-serif;
    }

    .report-container {
        margin-top: 30px;
    }

    .report-header {
        background: linear-gradient(135deg, #ff6ec7, #ff1a75);
        color: white;
        padding: 20px;
        border-radius: 12px 12px 0 0;
        text-align: center;
        font-size: 1.5em;
        font-weight: bold;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 0 0 12px 12px;
        overflow: hidden;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .report-table th {
        background: linear-gradient(135deg, #8e44ad, #a569bd);
        color: white;
        padding: 12px;
        text-align: center;
    }

    .report-table td {
        padding: 10px;
        text-align: center;
        border-bottom: 1px solid #f0f0f0;
    }

    .report-table tr:hover {
        background: #ffebf3;
    }

    .badge-kategori {
        background: #ff4d88;
        color: white;
        padding: 5px 12px;
        border-radius: 12px;
        font-weight: bold;
        font-size: 0.9em;
    }

    .total-summary {
        margin-top: 20px;
        text-align: right;
        font-size: 1.2em;
        font-weight: bold;
        color: #6a1b9a;
    }
</style>

<div class="container report-container">
    <div class="report-header">
        Laporan Penjualan  LuxeWear Market
    </div>

    <table class="report-table">
        <tr>
            <th>NO</th>
            <th>Nama User</th>
            <th>Nama Barang</th>
            <th>Kategori</th>
            <th>Jumlah</th>
            <th>Total Harga</th>
            <th>Tanggal Penjualan</th>
        </tr>

        <?php
        $data = mysqli_query($koneksi,"
            SELECT penjualan.*, 
                   user.user_nama, 
                   barang.nama_barang, 
                   barang.kategori
            FROM penjualan
            JOIN user ON penjualan.user_id = user.user_id
            JOIN barang ON penjualan.id_barang = barang.id_barang
            ORDER BY penjualan.id_jual DESC
        ");

        $no = 1;
        $grand_total = 0;
        while($d = mysqli_fetch_array($data)){
            $grand_total += $d['total_harga'];
        ?>
        <tr>
            <td><?= $no++; ?></td>
            <td><?= $d['user_nama']; ?></td>
            <td><?= $d['nama_barang']; ?></td>
            <td><span class="badge-kategori"><?= $d['kategori']; ?></span></td>
            <td><?= isset($d['jumlah']) ? $d['jumlah'] : 1; ?></td>
            <td>Rp <?= number_format($d['total_harga'],0,",","."); ?></td>
            <td><?= $d['tgl_jual']; ?></td>
        </tr>
        <?php } ?>
    </table>

    <br>

    <a href="laporan_cetak.php" target="_blank" class="btn btn-primary">
    Cetak Laporan
    </a>

    <div class="total-summary">
        Total Pendapatan: Rp <?= number_format($grand_total,0,",","."); ?>
    </div>

</div>
<br><br><br><br><br>
<?php include 'footer.php'; ?>
