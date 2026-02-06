<!DOCTYPE html>
<html>
<head>
    <title>Sistem Informasi Penjualan</title>
    <link rel="stylesheet" type="text/css" href="../assets/css/bootstrap.css">
    <script type="text/javascript" src="../assets/js/jquery.js"></script>
    <script type="text/javascript" src="../assets/js/bootstrap.js"></script>
</head>

<style>
    body {
        background: #fff5fa;
    }

    .navbar {
        border-radius: 0px;
        background: linear-gradient(135deg, #ff7eb3, #ff4d88);
        border: none;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .navbar-brand {
        font-weight: bold;
        color: white !important;
        font-size: 18px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .navbar-nav > li > a {
        color: white !important;
        font-weight: 600;
    }

    .navbar-nav > li > a:hover {
        background: rgba(255,255,255,0.2) !important;
        border-radius: 8px;
    }

    .navbar-text {
        color: white !important;
        font-weight: bold;
    }
</style>

<body>

<?php
    session_start();
    if($_SESSION['status']!="login"){
        header("location:../index.php?pesan=belum_login");
    }
?>

<nav class="navbar navbar-inverse">
    <div class="container-fluid">

        <div class="navbar-header">
            <a class="navbar-brand" href="index.php">
                <i class="glyphicon glyphicon-shopping-cart"></i> 
              LuxeWear Market
            </a>   
        </div>

        <div class="collapse navbar-collapse">
            <ul class="nav navbar-nav">

                <li class="active">
                    <a href="index.php"><i class="glyphicon glyphicon-home"></i> Dashboard</a>
                </li>

                 <li>
                    <a href="user.php"><i class="glyphicon glyphicon-user"></i> User</a>
                </li>

                <li>
                    <a href="barang.php"><i class="glyphicon glyphicon-modal-window"></i> Barang</a>
                </li>

                <li>
                    <a href="penjualan.php"><i class="glyphicon glyphicon-shopping-cart"></i> Penjualan</a>
                </li>

                <li>
                    <a href="laporan.php"><i class="glyphicon glyphicon-tags"></i> Laporan</a>
                </li>

                 <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false"><i glyphicon glyphicon-wrench></i>Pengaturan<span class="caret"></span></a>
                    <ul class="dropdown-menu">
                        <li><a href="ganti_password.php"><i class="glyphicon glyphicon-lock"></i>Ganti Password</a></li>
                    </ul>
                </li>

                <li>
                    <a href="logout.php"><i class="glyphicon glyphicon-log-out"></i> Log Out</a>
                </li>

            </ul>

            <ul class="nav navbar-nav navbar-right">
                <li>
                    <p class="navbar-text">
                        Halo, <b><?php echo $_SESSION['username']; ?></b>!
                    </p>
                </li>
            </ul>

        </div>
    </div>
</nav>

</body>
</html>
