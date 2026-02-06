<?php
include '../koneksi.php';

$id = $_GET['id'];

// Hapus transaksi yang pakai barang ini dulu
mysqli_query($koneksi, "DELETE FROM penjualan WHERE id_barang='$id'");

// Baru hapus barang
mysqli_query($koneksi, "DELETE FROM barang WHERE id_barang='$id'");

echo "<script>
alert('Barang dan transaksi terkait berhasil dihapus!');
window.location.href='barang.php';
</script>";
?>
