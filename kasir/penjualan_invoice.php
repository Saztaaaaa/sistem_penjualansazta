<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script src="../assets/js/jquery.js"></script>
    <script src="../assets/js/bootstrap.js"></script>

    <style>
        body{
            background: #fff5fa;
        font-family: Arial, sans-serif;
    }

    h2{
        color:#ff1a75;
        font-weight:bold;
    }

    .container{
        background:white;
        padding:25px;
        border-radius:15px;
        box-shadow:0 4px 10px rgba(0,0,0,0.1);
        margin-top:30px;
    }

    .btn-primary{
        background: linear-gradient(135deg,#ff7eb3,#ff758c);
        border:none;
    }

    .btn-primary:hover{
        background: linear-gradient(135deg,#ff6ec7,#ff1a75);
    }

    table th{
        background: linear-gradient(135deg,#ff7eb3,#ff758c);
        color:white;
        text-align:center;
    }

    h4{
        color:#ff1a75;
        font-weight:bold;
    }

    .badge-kategori{
        background: linear-gradient(135deg,#ff6ec7,#ff1a75);
        color:white;
        padding:5px 12px;
        border-radius:12px;
    }

    i{
        color:#ff1a75;
        }
    </style>
</head>

<body>

<?php
session_start();
if ($_SESSION['status']!="login") {
    header("location:../index.php?pesan=belum_login");
}
include '../koneksi.php';

$id = $_GET['id'];

$penjualan = mysqli_query($koneksi,"
    SELECT penjualan.*, user.user_nama 
    FROM penjualan
    JOIN user ON penjualan.user_id = user.user_id
    WHERE penjualan.id_jual='$id'
");

while ($t=mysqli_fetch_array($penjualan)) {
?>

<div class="container">
<div class="col-md-10 col-md-offset-1">

<center>
    <h2>TOKO PENJUALAN</h2>
</center>

<a href="penjualan_invoice_cetak.php?id=<?php echo $id; ?>" 
class="btn btn-primary pull-right">
<i class="glyphicon glyphicon-print"></i> Cetak
</a>

<br><br>

<table class="table">
<tr>
<th width="20%">No Invoice</th>
<th>:</th>
<th>INVOICE-<?php echo $t['id_jual']; ?></th>
</tr>

<tr>
<th>Tanggal Penjualan</th>
<th>:</th>
<th><?php echo $t['tgl_jual']; ?></th>
</tr>

<tr>
<th>Kasir</th>
<th>:</th>
<th><?php echo $t['user_nama']; ?></th>
</tr>

<tr>
<th>Total Harga</th>
<th>:</th>
<th><?php echo "Rp ".number_format($t['total_harga']); ?></th>
</tr>
</table>

<br>

<h4 class="text-center">Daftar Barang</h4>

<table class="table table-bordered table-striped">
<tr>
<th>Nama Barang</th>
<th>Kategori</th>
<th>Tanggal Jual</th>
<th>Harga</th>
<th>Subtotal</th>
</tr>

<?php
$barang = mysqli_query($koneksi,"
    SELECT barang.nama_barang, barang.kategori, barang.harga_jual,
           penjualan.tgl_jual, penjualan.total_harga
    FROM penjualan
    JOIN barang ON penjualan.id_barang = barang.id_barang
    WHERE penjualan.id_jual='$id'
");

while($p=mysqli_fetch_array($barang)){
?>

<tr>
<td><?php echo $p['nama_barang']; ?></td>
<td>
     <span style="background:#ff4d88;color:white;padding:5px 12px;border-radius:12px;">
        <?= $p['kategori']; ?>
    </span>
</td>
<td><?php echo $p['tgl_jual']; ?></td>
<td>Rp <?php echo number_format($p['harga_jual']); ?></td>
<td>Rp <?php echo number_format($p['total_harga']); ?></td>
</tr>

<?php } ?>

</table>

<br>
<p><center><i>"Terima Kasih Atas Pembelian Anda"</i></center></p>

</div>
</div>

<?php } ?>

</body>
</html>
