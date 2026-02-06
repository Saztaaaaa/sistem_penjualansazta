<?php
	include 'header.php';
	include '../koneksi.php';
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
		text-align:center;
	}

	.btn-info {
		background: linear-gradient(135deg, #6a85ff, #a777e3);
		border: none;
		color: white;
		border-radius: 20px;
	}

	.btn-warning {
		background: linear-gradient(135deg, #fbc531, #f5a623);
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
			<h4>Data User  LuxeWear Market</h4>
		</div>

		<div class="panel-body">

			<a href="user_tambah.php" class="btn btn-sm btn-info pull-right">+ Tambah</a>

			<!-- FILTER ROLE -->
			<form method="get" class="form-inline">
				<label>Filter Role:</label>
				<select name="kategori" class="form-control" onchange="this.form.submit()">
					<option value="">Semua</option>
					<option value="Admin">Admin</option>
					<option value="Kasir">Kasir</option>
				</select>
			</form>

			<br><br>

			<table class="table table-bordered table-striped">
				<tr>
					<th width="1%">No</th>
					<th>ID</th>
					<th>Username</th>
					<th>Role</th>
					<th>Password</th>
					<th>Nama User</th>
					<th>Status</th>
					<th width="20%">OPSI</th>		
				</tr>

				<?php 
				$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : "";

				if($kategori != ""){
					$data = mysqli_query($koneksi,"SELECT * FROM user WHERE user_status='$kategori'");
				}else{
					$data = mysqli_query($koneksi,"SELECT * FROM user");
				}

				$no = 1;
				while($d=mysqli_fetch_array($data)){
				?>
				<tr>
					<td><?php echo $no++; ?></td>
					<td>USER-<?php echo $d['user_id']; ?></td>
					<td><?php echo $d['username']; ?></td>

					<!-- BADGE ROLE -->
					<td>
						<?php 
						$role = $d['user_status'];
						$color = ($role == 'Admin') ? '#6a85ff' : '#ff4d88';
						?>
						<span style="background:<?= $color; ?>;color:white;padding:6px 14px;border-radius:14px;font-weight:bold;">
							<?= $role; ?>
						</span>
					</td>

					<td><?php echo $d['password']; ?></td>
					<td><?php echo $d['user_nama']; ?></td>
					<td><?php echo $d['user_status']; ?></td>					
					<td>
						
						<a href="user_edit.php?id=<?php echo $d['user_id']; ?>" class="btn btn-sm btn-info">Edit</a>
						<a href="user_hapus.php?id=<?php echo $d['user_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
					</td>
				</tr>
				<?php } ?>
			</table>

		</div>
	</div>
</div>

<br><br><br>

<?php include 'footer.php'; ?>
