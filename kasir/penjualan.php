<?php include 'header.php'; ?>
<?php include '../koneksi.php'; ?>

<style>
    body {
        background: #fff5fa;
    }

    .panel {
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.12);
        border: none;
    }

    .panel-heading {
        background: linear-gradient(135deg, #ff7eb3, #ff4d88);
        color: white;
        font-weight: bold;
        border-radius: 18px 18px 0 0;
        text-align: center;
    }

    .table th {
        background: #ffe0ec;
        color: #ff4d88;
        text-align: center;
    }

    .table td {
        vertical-align: middle;
    }

    .btn-info {
        background: linear-gradient(135deg, #ff80bf, #ff4d88);
        border: none;
        border-radius: 20px;
        font-weight: bold;
        color: white;
    }

    .btn-warning {
        background: linear-gradient(135deg, #ffc1e3, #ff80bf);
        border: none;
        border-radius: 20px;
        font-weight: bold;
        color: #b30059;
    }

    .btn-danger {
        border-radius: 20px;
        font-weight: bold;
    }

    .badge-kategori {
        background: #ff4d88;
        color: white;
        padding: 5px 12px;
        border-radius: 12px;
        font-size: 12px;
    }
</style>

<div class="container">

    <div class="panel">

        <div class="panel-heading">
            <h4>Data Penjualan  LuxeWear Market</h4>
        </div>

        <div class="panel-body">

            <a href="penjualan_tambah.php" class="btn btn-sm btn-info pull-right">TAMBAH</a>
            <br><br>

            <!-- FILTER KATEGORI -->
            <form method="get" class="form-inline">
                <label>Filter Kategori:</label>
                <select name="kategori" class="form-control" onchange="this.form.submit()">
                    <option value="">Semua</option>
                    <option value="Sepatu">Sepatu</option>
                    <option value="Baju">Baju</option>
                    <option value="Hijab">Hijab</option>
                    <option value="Aksesoris">Aksesoris</option>
                </select>
            </form>

            <br>

            <table class="table table-bordered table-striped">
                <tr>
                    <th>No</th>
                    <th>Tanggal Jual</th>
                    <th>Nama Kasir</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Harga Jual</th>
                    <th>Total Harga</th>
                    <th>Opsi</th>
                </tr>

                <?php
                $no = 1;
                $data = mysqli_query($koneksi,"
                    SELECT penjualan.*, user.user_nama, barang.nama_barang, barang.harga_jual, barang.kategori
                    FROM penjualan
                    JOIN user ON penjualan.user_id = user.user_id
                    JOIN barang ON penjualan.id_barang = barang.id_barang
                    ORDER BY penjualan.id_jual DESC
                ");

                while($d = mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $d['tgl_jual']; ?></td>
                    <td><?= $d['user_nama']; ?></td>
                    <td><?= $d['nama_barang']; ?></td>

                    <td>
                        <span class="badge-kategori">
                            <?= $d['kategori']; ?>
                        </span>
                    </td>

                    <td><?php echo "Rp. ".number_format($d['harga_jual']) ." "; ?></td>
                    <td><?php echo "Rp. ".number_format($d['total_harga']) ." "; ?></td>

                    <td>
                        <a href="penjualan_invoice.php?id=<?= $d['id_jual']; ?>" class="btn btn-sm btn-warning">Invoice</a>
                        <a href="penjualan_edit.php?id=<?= $d['id_jual']; ?>" class="btn btn-sm btn-info">Edit</a>
                        <a href="penjualan_hapus.php?id=<?= $d['id_jual']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>           
                    </td>
                </tr>
                <?php } ?>
            </table>

        </div>

    </div>

</div>

<br><br>

<?php include 'footer.php'; ?>
