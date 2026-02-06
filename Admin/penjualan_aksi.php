<?php
include '../koneksi.php';

$tgl_jual = $_POST['tgl_jual'];
$user_id  = $_POST['user_id'];
$id_barang = $_POST['id_barang'];
$jumlah    = $_POST['jumlah'];

for($i = 0; $i < count($id_barang); $i++) {

    if($id_barang[$i] != "" && (int)$jumlah[$i] > 0){

        // ambil data barang
        $q = mysqli_query($koneksi, "
            SELECT harga_jual, stok 
            FROM barang 
            WHERE id_barang='".$id_barang[$i]."'
        ");

        $b = mysqli_fetch_assoc($q);

        $harga_jual = $b['harga_jual'];
        $jml = (int)$jumlah[$i];

        // cek stok
        if($jml > $b['stok']){
            echo "<script>alert('Stok tidak cukup');history.back();</script>";
            exit;
        }

        $total_harga = $harga_jual * $jml;
        $stok_baru   = $b['stok'] - $jml;

        // update stok
        mysqli_query($koneksi,"
            UPDATE barang 
            SET stok='$stok_baru' 
            WHERE id_barang='".$id_barang[$i]."'
        ");

        // simpan penjualan
        mysqli_query($koneksi,"
            INSERT INTO penjualan
            (tgl_jual, user_id, id_barang, jumlah, total_harga)
            VALUES
            ('$tgl_jual','$user_id','".$id_barang[$i]."','$jml','$total_harga')
        ");
    }
}

header("location:penjualan.php");
?>
