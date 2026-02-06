<?php
include '../koneksi.php';

$id_jual = $_GET['id'];

// Ambil id_barang dari transaksi penjualan
$query = mysqli_query($koneksi, "SELECT id_barang FROM penjualan WHERE id_jual='$id_jual'");
$data = mysqli_fetch_assoc($query);
$id_barang = $data['id_barang'];

// Hapus data penjualan
mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_jual='$id_jual'");

// Jika mau hapus barang juga (opsional: hanya jika barang tidak dipakai di transaksi lain)
$cek = mysqli_query($koneksi, "SELECT * FROM penjualan WHERE id_barang='$id_barang'");
if(mysqli_num_rows($cek) == 0){
    mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id_barang'");
}

echo "<script>alert('Data berhasil dihapus'); window.location.href='penjualan.php'</script>";
?>
