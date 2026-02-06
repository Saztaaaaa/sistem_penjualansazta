<?php
    include 'header.php';
    include '../koneksi.php';
?>

<style>
    body {
        background: #fff5fa;
    }

    .alert-warning {
        background: linear-gradient(135deg, #ff7eb3, #ff4d88);
        color: white;
        border-radius: 15px;
        border: none;
    }

    .dashboard-card {
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        transition: 0.25s ease;
        cursor: pointer;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(255,77,136,0.35);
        opacity: 0.95;
    }

    .panel-warning {
        background: linear-gradient(135deg, #ffb6d5, #ff7eb3);
        color: white;
        border: none;
    }

    .panel-success {
        background: linear-gradient(135deg, #6a85ff, #a777e3);
        color: white;
        border: none;
    }

    .panel-danger {
        background: linear-gradient(135deg, #ff9a9e, #fad0c4);
        color: white;
        border: none;
    }

    .panel-info {
        background: linear-gradient(135deg, #a18cd1, #fbc2eb);
        color: white;
        border: none;
    }

    .table th {
        background: linear-gradient(135deg, #ff7eb3, #ff4d88);
        color: white;
        text-align: center;
    }

    .table td {
        vertical-align: middle;
    }
</style>


<div class="container">

    <!-- Welcome Banner -->
    <div class="alert alert-warning text-center">
        <h4 style="margin-bottom: 0px;">
            <b>Selamat Datang Admin!</b> di Sistem Informasi LuxeWear Market
        </h4>
    </div>

    <!-- Dashboard Panel -->
    <div class="panel dashboard-card">
        <div class="panel-heading">
            <h4>Dashboard Admin</h4>
        </div>

        <div class="panel-body">
            <div class="row">

                <!-- Total User -->
                <div class="col-md-3">
                    <a href="user.php" style="text-decoration:none;">
                        <div class="panel panel-warning dashboard-card">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-user"></i>
                                    <span class="pull-right">
                                        <?php
                                            $u = mysqli_query($koneksi,"SELECT * FROM user");
                                            echo mysqli_num_rows($u);
                                        ?>
                                    </span>
                                </h1>
                                Total User
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Produk -->
                <div class="col-md-3">
                    <a href="barang.php" style="text-decoration:none;">
                        <div class="panel panel-success dashboard-card">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-modal-window"></i>
                                    <span class="pull-right">
                                        <?php
                                            $p = mysqli_query($koneksi,"SELECT * FROM barang");
                                            echo mysqli_num_rows($p);
                                        ?>
                                    </span>
                                </h1>
                                Total Produk
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Transaksi -->
                <div class="col-md-3">
                    <a href="penjualan.php" style="text-decoration:none;">
                        <div class="panel panel-danger dashboard-card">
                            <div class="panel-heading">
                                <h1>
                                    <i class="glyphicon glyphicon-shopping-cart"></i>
                                    <span class="pull-right">
                                        <?php
                                            $t = mysqli_query($koneksi,"SELECT * FROM penjualan");
                                            echo mysqli_num_rows($t);
                                        ?>
                                    </span>
                                </h1>
                                Total Penjualan
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Total Pendapatan -->
                <div class="col-md-3">
                    <div class="panel panel-info dashboard-card">
                        <div class="panel-heading">
                            <h1>
                                <i class="glyphicon glyphicon-usd"></i>
                                <span class="pull-right">
                                    <?php
                                        $total = mysqli_query($koneksi,"SELECT SUM(total_harga) as total FROM penjualan");
                                        $row = mysqli_fetch_assoc($total);
                                        echo "Rp ".number_format($row['total'],0,",",".");
                                    ?>
                                </span>
                            </h1>
                            Total Pendapatan
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
            <div class="panel dashboard-card">
                <div class="panel-heading">
                    <h4>Riwayat Penjualan Terakhir</h4>
                </div>

                <div class="panel-body">
            <table class="table table-bordered table-striped table-hover">
                <tr>
                    <th width="1%">NO</th>
                    <th>Nama User</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Tanggal Penjualan</th>
                </tr>

                <?php
                    $data = mysqli_query($koneksi,
                        "SELECT penjualan.*, 
                                user.user_nama, 
                                barang.nama_barang, 
                                barang.kategori
                        FROM penjualan 
                        JOIN user ON penjualan.user_id = user.user_id
                        JOIN barang ON penjualan.id_barang = barang.id_barang
                        ORDER BY penjualan.id_jual DESC 
                        LIMIT 10");

                    $no = 1;
                    while ($d=mysqli_fetch_array($data)){
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo $d['user_nama']; ?></td>
                    <td><?php echo $d['nama_barang']; ?></td>
                    <td>
                        <span style="background:#ff4d88;color:white;padding:5px 12px;border-radius:12px;">
                            <?= $d['kategori']; ?>
                        </span>
                    </td>
                    <td><?php echo isset($d['jumlah']) ? $d['jumlah'] : 1; ?></td>
                    <td>Rp <?php echo number_format($d['total_harga'],0,",","."); ?></td>
                    <td><?php echo $d['tgl_jual']; ?></td>
                </tr>
                <?php } ?>
            </table>
        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
