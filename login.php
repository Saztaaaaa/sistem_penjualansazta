<?php
session_start();
include 'koneksi.php';

// ambil input
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

// pakai MD5 karena kamu tulis MD5 di DB
$password_md5 = md5($password);

// ambil data user berdasarkan username & password
$sql  = "SELECT * FROM user WHERE username=? AND password=?";
$stmt = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($stmt, "ss", $username, $password_md5);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) === 1){
    $user = mysqli_fetch_assoc($result);

    // set session
    $_SESSION['user_id']     = $user['user_id'];
    $_SESSION['username']    = $user['username'];
    $_SESSION['user_status'] = $user['user_status']; // admin / kasir
    $_SESSION['status']      = "login";

    // redirect sesuai role
    if($user['user_status'] === 'admin'){
        header("location:admin/index.php");
    } else {
        header("location:kasir/index.php");
    }
    exit;
} else {
    header("location:index.php?pesan=gagal");
    exit;
}
?>