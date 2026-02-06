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

    .alert-success{
        border-radius:12px;
        background:#ffe0ec;
        border:none;
        color:#cc0066;
        font-weight:bold;
        text-align:center;
    }
</style>

<div class="container">	
    <br/>
    <br/>
    <br/>

    <div class="col-md-5 col-md-offset-3">

        <?php 
        if(isset($_GET['pesan'])){
            if($_GET['pesan'] == "oke"){
                echo "<div class='alert alert-success'>Password telah diganti!</div>";
            }
        }
        ?>		

        <div class="panel">
            <div class="panel-heading">
                <h4>Ganti Password  LuxeWear Market</h4>
            </div>

            <div class="panel-body">

                <form method="post" action="ganti_password_aksi.php">

                    <div class="form-group">
                        <label>Password Baru</label>
                        <input type="password" class="form-control" name="password_baru" placeholder="Masukkan Password Baru Anda .." required>
                    </div>	

                    <br/>

                    <div class="text-center">
                        <input type="submit" class="btn btn-primary" value="Ganti Password">	
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>
