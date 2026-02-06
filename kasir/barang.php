<?php
	include 'header.php';
?>

<style>
	body {
		background: #fff5fa;
	}

	.panel {
		border-radius: 16px;
		box-shadow: 0 8px 20px rgba(0,0,0,0.12);
		border: none;
	}

	.panel-heading {
		background: linear-gradient(135deg, #ff7eb3, #ff4d88);
		color: white;
		font-weight: bold;
		border-radius: 16px 16px 0 0;
	}

	.btn-info {
		background: linear-gradient(135deg, #6a85ff, #a777e3);
		border: none;
		color: white;
		border-radius: 20px;
	}

	.btn-danger {
		background: linear-gradient(135deg, #ff4d6d, #ff758c);
		border: none;
		border-radius: 20px;
	}

	.table th {
		background: linear-gradient(135deg, #ff7eb3, #ff4d88);
		color: white;
		text-align: center;
	}

	.table td {
		vertical-align: middle;
	}

	.table tr:hover {
		background: #fff0f6;
	}
</style>

<div class="container">
	<div class="panel">
		<div class="panel-heading">
			<h4>Data Barang  LuxeWear Market</h4>
		</div>

		<div class="panel-body">
			<a href="barang_tambah.php" class="btn btn-sm btn-info pull-right">+ Tambah</a>
			<br><br>

			<!-- FILTER KATEGORI -->
			<form method="get" class="form-inline">
				<label>Filter Kategori:</label>
				<select name="kategori" class="form-control" onchange="this.form.submit()">
					<option value="">Semua</option>
					<option value="Sepatu">Sepatu</option>
					<option value="Baju">Baju</option>
					<option value="Hijab">Hijab</option>
					<option value="Aksesoris">Aksesoris</option>
				</select>
			</form>

			<br>

			<table class="table table-bordered table-striped">
				<tr>
					<th width="1%">No</th>                                                                                
					<th>Kategori</th>   
					<th>Nama Barang</th>   
					<th>Harga Beli</th>
					<th>Harga Jual</th>
					<th>Stok</th>
					<th width="15%">Opsi</th>
				</tr>

				<?php
					include '../koneksi.php';

					$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";

					if($kategori != ""){
						$data = mysqLi_query($koneksi,"select * from barang WHERE kategori='$kategori'");
					}else{
						$data = mysqLi_query($koneksi,"select * from barang");
					}

					$no = 1;
					while ($d=mysqLi_fetch_array($data)){
				?>
				<tr>
					<td><?php echo $no++; ?></td>
					<td>
					    <span style="background:#ff4d88;color:white;padding:5px 12px;border-radius:12px;">
					        <?= $d['kategori']; ?>
					    </span>
					</td>

					<td><?php echo $d['nama_barang']; ?></td>
					<td><?php echo "Rp. ".number_format($d['harga_beli']) ." "; ?></td>
					<td><?php echo "Rp. ".number_format($d['harga_jual']) ." "; ?></td>
					<td><?php echo $d['stok']; ?></td>
					<td>
						<a href="barang_edit.php?id=<?php echo $d['id_barang'];?>" class="btn btn-sm btn-info">Edit</a>
						<a href="barang_hapus.php?id=<?php echo $d['id_barang'];?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus data?')">Hapus</a>
					</td>
				</tr>
				<?php } ?>
			</table>

		</div>
	</div>
</div>
<br><br>
<?php include 'footer.php'; ?>
