<?php
	include '../koneksi.php';
	$id 	= $_POST['id'];
	$nama 	= $_POST['nama'];
	$harga_beli = $_POST['harga_beli'];
	$harga_jual = $_POST['harga_jual'];
	$stok = $_POST['stok'];
	$kategori = $_POST['kategori'];


	mysqLi_query($koneksi,"update barang set nama_barang='$nama', harga_beli='$harga_beli', harga_jual='$harga_jual', kategori='$kategori', stok='$stok' where id_barang='$id'");

	echo"<script>alert('Data sudah diubah'); window.location.href='barang.php'</script>";
?>