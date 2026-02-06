<?php
include '../koneksi.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Penjualan</title>

    <style>
        body{
            font-family: Arial, sans-serif;
            background:#fff5fa;
        }

        h2{
            text-align:center;
            margin-bottom: 20px;
            color:#ff4d88;
        }

        table{
            width:100%;
            border-collapse: collapse;
        }

        table, th, td{
            border:1px solid #ffb3d1;
        }

        th{
            background: linear-gradient(135deg, #ff7eb3, #ff4d88);
            color:white;
            padding:8px;
        }

        td{
            padding:6px;
            text-align:center;
        }

        .total{
            background:#ffe0ec;
            font-weight:bold;
            color:#cc0066;
        }
    </style>
</head>
<body>

<h2>LAPORAN PENJUALAN  LuxeWear Market</h2>

<table>
    <tr>
        <th>No</th>
        <th>Nama User</th>
        <th>Nama Barang</th>
        <th>Kategori</th>
        <th>Total Harga</th>
        <th>Tanggal</th>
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
    <td>
            <span style="background:#ff4d88;color:white;padding:5px 12px;border-radius:12px;">
                 <?= $d['kategori']; ?>
             </span>
    </td>
    <td>Rp <?= number_format($d['total_harga'],0,",","."); ?></td>
    <td><?= $d['tgl_jual']; ?></td>
</tr>

<?php } ?>

<tr class="total">
    <td colspan="4">Total Pendapatan</td>
    <td colspan="2">
        Rp <?= number_format($grand_total,0,",","."); ?>
    </td>
</tr>

</table>

<script>
window.print();
</script>

</body>
</html>
