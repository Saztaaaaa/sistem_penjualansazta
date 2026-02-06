<?php include 'header.php'; ?>
<?php
// koneksi database
include '../koneksi.php';

// ambil id user dari URL
$id = $_GET['id'];

// ambil data user berdasarkan id
$data = mysqli_query($koneksi,"SELECT * FROM user WHERE user_id='$id'");
$u = mysqli_fetch_array($data);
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
    <div class="panel">
        <div class="panel-heading">
            <h4>Edit User  LuxeWear Market</h4>
        </div>

        <div class="panel-body">

            <div class="col-md-8 col-md-offset-2">
                <a href="user.php" class="btn btn-sm btn-info pull-right">Kembali</a>
                <br><br>

                <form method="post" action="user_update_aksi.php">

                    <!-- id user -->
                    <input type="hidden" name="user_id" value="<?php echo $u['user_id']; ?>">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="user_nama" class="form-control"
                               value="<?php echo $u['user_nama']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control"
                               value="<?php echo $u['username']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Kosongkan jika tidak diubah">
                    </div>

                    <div class="form-group">
                        <label>Status User</label>
                        <select name="user_status" class="form-control" required>
                            <option value="1" <?php if($u['user_status']==1) echo "selected"; ?>>Admin</option>
                            <option value="2" <?php if($u['user_status']==2) echo "selected"; ?>>Kasir</option>
                        </select>
                    </div>

                    <br>

                    <input type="submit" class="btn btn-primary" value="Update">

                </form>

            </div>

        </div>
    </div>
</div>
<?php
    include 'footer.php';
?>