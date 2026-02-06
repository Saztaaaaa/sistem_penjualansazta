<!DOCTYPE html>
<html>
<head>
    <title>
        Sistem Informasi Penjualan
    </title>

    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css">
    <script type="text/javascript" src="assets/js/jquery.js"></script>
    <script type="text/javascript" src="assets/js/bootstrap.js"></script>

    <!-- Font Awesome Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body style="background: linear-gradient(135deg, #ff7eb3, #ff758c); min-height: 100vh;">

<br><br>

<div class="container">
    <div class="col-md-4 col-md-offset-4">

        <?php
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == "gagal") {
                echo "<div class='alert alert-danger'>Login Gagal! Username atau Password SALAH!</div>";
            } elseif ($_GET['pesan'] == "logout") {
                echo "<div class='alert alert-info'>Anda telah berhasil logout</div>";
            } elseif ($_GET['pesan'] == "belum_login") {
                echo "<div class='alert alert-danger'>Anda harus login untuk mengakses halaman admin!</div>";
            }
        }
        ?>

        <form method="post" action="login.php">

            <div class="panel" style="
                border-radius: 20px;
                backdrop-filter: blur(12px);
                background: rgba(255,255,255,0.25);
                box-shadow: 0 15px 35px rgba(0,0,0,0.25);
                padding: 25px;
            ">

                <!-- ICON + JUDUL -->
                <center style="margin-bottom: 20px;">
                    <i class="fa-solid fa-cart-shopping" style="font-size: 48px; color: white;"></i>
                    <h4 style="color: white; font-weight: bold; margin-top: 10px;">
                        SISTEM INFORMASI PENJUALAN
                    </h4>
                </center>

                <div class="panel-body">

                    <!-- INPUT USERNAME -->
                    <div class="form-group">
                        <label style="color: white; font-weight: 600;">Username</label>
                        <input type="text" class="form-control" name="username"
                               style="border-radius: 12px; padding: 12px;">
                    </div>

                    <br>

                    <!-- INPUT PASSWORD -->
                    <div class="form-group">
                        <label style="color: white; font-weight: 600;">Password</label>
                        <input type="password" class="form-control" name="password"
                               style="border-radius: 12px; padding: 12px;">
                    </div>

                    <br>

                    <!-- TOMBOL LOGIN -->
                    <input type="submit" class="btn btn-primary" value="Log-in" style="
                        width: 100%;
                        border-radius: 25px;
                        background: linear-gradient(135deg, #ff4d88, #ff0066);
                        border: none;
                        font-weight: bold;
                        padding: 12px;
                        font-size: 16px;
                    ">

                    <!-- KETERANGAN AKUN DEMO -->
                   <br><br><br>
                        <div class="alert" role="alert" style="
                            background: rgba(255, 126, 179, 0.25);
                            border: 1px solid #ff7eb3;
                            color: #ff4d88;
                            border-radius: 12px;
                        ">
                            <h6 class="mb-3"><strong>AKUN DEMO  :</strong></h6>

                            <p class="mb-2"><strong>Admin:</strong><br>
                               Username: sztaa<br>
                               Password : szta1
                            </p>

                            <p class="mb-0"><strong>User:</strong><br>
                               Username: viana<br>
                               Password : kasir1
                            </p>
                        </div>

                </div>

            </div>

        </form>

    </div>
</div>

</body>
</html>
