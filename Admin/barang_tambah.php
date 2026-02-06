<?php include 'header.php'; ?>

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

    label {
        font-weight: 600;
        color: #ff4d88;
    }

    .form-control {
        border-radius: 12px;
        padding: 10px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ff4d88, #ff0066);
        border: none;
        border-radius: 25px;
        font-weight: bold;
        padding: 10px 30px;
    }
</style>

<div class="container">
    <br/>
    <br/>
    <br/>

    <div class="col-md-5 col-md-offset-3">

        <div class="panel">

            <div class="panel-heading">
                <h4>Tambah Barang Baru  LuxeWear Market</h4>
            </div>

            <div class="panel-body">

                <form method="post" action="barang_aksi.php">

                    <!-- TAMBAHAN KATEGORI -->
                    <div class="form-group">
                        <label>Kategori</label>
                        <select class="form-control" name="kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Sepatu">Sepatu</option>
                            <option value="Baju">Baju</option>
                            <option value="Hijab">Hijab</option>
                            <option value="Aksesoris">Aksesoris</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Nama Barang</label>
                        <input type="text" class="form-control" name="nama_barang" placeholder="Masukkan nama barang ..">
                    </div>

                    <div class="form-group">
                        <label>Harga Beli</label>
                        <input type="number" class="form-control" name="harga_beli" placeholder="Masukkan harga beli ..">
                    </div>

                    <div class="form-group">
                        <label>Harga Jual</label>
                        <input type="text" class="form-control" name="harga_jual" placeholder="Masukkan harga jual ..">
                    </div>

                    <div class="form-group">
                        <label>Stok</label>
                        <input type="number" class="form-control" name="stok" placeholder="Masukkan stok ..">
                    </div>

                    <br/>

                    <div class="text-center">
                        <input type="submit" class="btn btn-primary" value="Simpan Barang">
                    </div>

                </form>

            </div>

        </div>

    </div>
</div>

<?php include 'footer.php'; ?>
