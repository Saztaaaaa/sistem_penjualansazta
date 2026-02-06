<?php
include '../koneksi.php';

$user_id     = $_POST['user_id'];
$user_nama   = $_POST['user_nama'];
$username    = $_POST['username'];
$password    = $_POST['password'];
$user_status = $_POST['user_status'];

if($password != ""){
    $password = md5($password);
    mysqli_query($koneksi,"UPDATE user SET
        user_nama='$user_nama',
        username='$username',
        password='$password',
        user_status='$user_status'
        WHERE user_id='$user_id'");
} else {
    mysqli_query($koneksi,"UPDATE user SET
        user_nama='$user_nama',
        username='$username',
        user_status='$user_status'
        WHERE user_id='$user_id'");
}

header("location:user.php");