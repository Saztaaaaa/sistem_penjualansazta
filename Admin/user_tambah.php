<?php 
include 'header.php';
include '../koneksi.php';
?>

<style>
    body {
        background: #fff5fa;
    }

    .panel {
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        border: none;
    }

    .panel-heading {
        background: linear-gradient(135deg, #ff7eb3, #ff4d88);
        color: white;
        font-weight: bold;
        border-radius: 16px 16px 0 0;
    }

    .form-control {
        border-radius: 12px;
    }

    .btn-info {
        background: linear-gradient(135deg, #6a85ff, #a777e3);
        border: none;
        color: white;
        border-radius: 20px;
    }

    .btn-primary {
        background: linear-gradient(135deg, #ff4d88, #ff0066);
        border: none;
        border-radius: 20px;
        font-weight: bold;
        padding: 10px 25px;
    }

    label {
        font-weight: 600;
        color: #ff4d88;
    }
</style>


<div class="container">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Tambah User  LuxeWear Market</h4>
        </div>

        <div class="panel-body">

            <div class="col-md-6 col-md-offset-3">

                <a href="user.php" class="btn btn-sm btn-info pull-right">Kembali</a>
                <br><br>

                <form method="post" action="user_aksi.php">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="user_nama" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Status User</label>
                        <select name="user_status" class="form-control" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="1">Admin</option>
                            <option value="2">Kasir</option>
                        </select>
                    </div>

                    <br>

                    <input type="submit" class="btn btn-primary" value="Simpan">

                </form>

            </div>

        </div>
    </div>
</div>
<?php
    include 'footer.php';
?>