<?php
	include 'header.php';
?>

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

	.form-control {
		border-radius: 12px;
		padding: 10px;
	}

	label {
		font-weight: 600;
		color: #ff4d88;
	}

	.btn-primary {
		background: linear-gradient(135deg, #ff4d88, #ff0066);
		border: none;
		border-radius: 25px;
		font-weight: bold;
		padding: 10px 30px;
	}
</style>

<div class="container">
	<br/><br/><br/>

	<div class="col-md-5 col-md-offset-3">

		<div class="panel">
			<div class="panel-heading">
				<h4>Edit Barang  LuxeWear Market</h4>			
			</div>

			<div class="panel-body">

				<?php
					include '../koneksi.php';
					$id = $_GET['id'];
					$data = mysqLi_query($koneksi,"select * from barang where id_barang='$id'");
					while ($d=mysqLi_fetch_array($data)){
				?>

					<form method="post" action="barang_update.php">

						<!-- TAMBAHAN KATEGORI -->
						<div class="form-group">
							<label>Kategori</label>
							<select name="kategori" class="form-control" required>
								<option value="Sepatu" <?php if($d['kategori']=="Sepatu") echo "selected"; ?>>Sepatu</option>
								<option value="Baju" <?php if($d['kategori']=="Baju") echo "selected"; ?>>Baju</option>
								<option value="Hijab" <?php if($d['kategori']=="Hijab") echo "selected"; ?>>Hijab</option>
								<option value="Aksesoris" <?php if($d['kategori']=="Aksesoris") echo "selected"; ?>>Aksesoris</option>
							</select>
						</div>

						<div class="form-group">
							<label>Nama Barang</label>
							<input type="hidden" name="id" value="<?php echo $d['id_barang']; ?>">
							<input type="text" name="nama" class="form-control" value="<?php echo $d['nama_barang']; ?>">
						</div>

						<div class="form-group">
							<label>Harga Beli</label>
							<input type="number" name="harga_beli" class="form-control" value="<?php echo $d['harga_beli']; ?>">
						</div>

						<div class="form-group">
							<label>Harga Jual</label>
							<input type="number" name="harga_jual" class="form-control" value="<?php echo $d['harga_jual']; ?>">
						</div>

						<div class="form-group">
							<label>Stok</label>
							<input type="number" name="stok" class="form-control" value="<?php echo $d['stok']; ?>">
						</div>

						<br>

						<div class="text-center">
							<input type="submit" class="btn btn-primary" value="Simpan Perubahan">
						</div>

					</form>

				<?php } ?>

			</div>
		</div>

	</div>
</div>

<?php include 'footer.php'; ?>
