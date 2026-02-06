00000

<?php
include '../koneksi.php';

$id = $_GET['id'];

$penjualan = mysqli_query($koneksi,"
    SELECT penjualan.*, user.user_nama 
    FROM penjualan
    JOIN user ON penjualan.user_id = user.user_id
    WHERE penjualan.id_jual='$id'
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Invoice</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#fff5fa;
        }

        .invoice-box{
            background:white;
            padding:25px;
            border-radius:15px;
            width:800px;
            margin:auto;
            box-shadow:0 4px 10px rgba(0,0,0,0.1);
        }

        h2{
            text-align:center;
            color:#ff1a75;
        }

        table{
            width:100%;
            border-collapse: collapse;
            margin-top:15px;
        }

        table, th, td{
            border:1px solid #ddd;
        }

        th{
            background: linear-gradient(135deg,#ff7eb3,#ff758c);
            color:white;
            padding:8px;
            text-align:center;
        }

        td{
            padding:8px;
            text-align:center;
        }

        .info-table td{
            border:none;
            text-align:left;
            padding:5px;
        }

        .badge-kategori{
            background: linear-gradient(135deg,#ff6ec7,#ff1a75);
            color:white;
            padding:4px 10px;
            border-radius:12px;
        }

        .footer{
            margin-top:25px;
            text-align:center;
            color:#ff1a75;
            font-style:italic;
        }
    </style>
</head>

<body onload="window.print()">

<div class="invoice-box">

<?php while($t=mysqli_fetch_array($penjualan)){ ?>

<h2>LUXEWEAR MARKET</h2>

<table class="info-table">
<tr>
<td width="30%">No Invoice</td>
<td>: INVOICE-<?= $t['id_jual']; ?></td>
</tr>

<tr>
<td>Tanggal Penjualan</td>
<td>: <?= $t['tgl_jual']; ?></td>
</tr>

<tr>
<td>Kasir</td>
<td>: <?= $t['user_nama']; ?></td>
</tr>

<tr>
<td>Total Harga</td>
<td>: Rp <?= number_format($t['total_harga'],0,",","."); ?></td>
</tr>
</table>


<h4 style="text-align:center;color:#ff1a75;">Daftar Barang</h4>

<table>
<tr>
<th>Nama Barang</th>
<th>Kategori</th>
<th>Harga</th>
<th>Subtotal</th>
</tr>

<?php
$barang = mysqli_query($koneksi,"
    SELECT barang.nama_barang, barang.kategori, barang.harga_jual,
           penjualan.total_harga
    FROM penjualan
    JOIN barang ON penjualan.id_barang = barang.id_barang
    WHERE penjualan.id_jual='$id'
");

while($p=mysqli_fetch_array($barang)){
?>

<tr>
<td><?= $p['nama_barang']; ?></td>
<td>
<span class="badge-kategori">
<?= $p['kategori']; ?>
</span>
</td>
<td>Rp <?= number_format($p['harga_jual'],0,",","."); ?></td>
<td>Rp <?= number_format($p['total_harga'],0,",","."); ?></td>
</tr>

<?php } ?>

</table>

<div class="footer">
    "Terima Kasih Atas Pembelian Anda di LuxeWear Market"
</div>

<?php } ?>

</div>

</body>
</html>
