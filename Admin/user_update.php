<?php 
include 'header.php';
include '../koneksi.php';

// ambil id user dari URL
$id = $_GET['id'];

// ambil data user berdasarkan id
$data = mysqli_query($koneksi,"SELECT * FROM user WHERE user_id='$id'");
$d = mysqli_fetch_array($data);
?>

<div class="container">
    <div class="panel panel-default">
        <div class="panel-heading">
            <h4>Edit User  LuxeWear Market</h4>
        </div>
        <div class="panel-body">

            <div class="col-md-6 col-md-offset-3">

                <a href="user.php" class="btn btn-sm btn-info pull-right">Kembali</a>
                <br><br>

                <form method="post" action="user_update_aksi.php">

                    <input type="hidden" name="user_id" value="<?php echo $d['user_id']; ?>">

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="user_nama" class="form-control" 
                               value="<?php echo $d['user_nama']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" 
                               value="<?php echo $d['username']; ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="Kosongkan jika tidak diubah">
                    </div>

                    <div class="form-group">
                        <label>Status User</label>
                        <select name="user_status" class="form-control" required>
                            <option value="1" <?php if($d['user_status']==1){echo "selected";} ?>>Admin</option>
                            <option value="2" <?php if($d['user_status']==2){echo "selected";} ?>>Kasir</option>
                        </select>
                    </div>

                    <input type="submit" class="btn btn-primary" value="Update">

                </form>

            </div>

        </div>
    </div>
</div>