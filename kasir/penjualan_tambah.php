<?php 
include 'header.php'; 
include '../koneksi.php';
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
label {
    color: #ff4d88;
    font-weight: 600;
}
.form-control {
    border-radius: 12px;
    padding: 10px;
}
.table th {
    background: #ffe0ec;
    color: #ff4d88;
    text-align: center;
}
.btn-primary {
    background: linear-gradient(135deg, #ff4d88, #ff0066);
    border: none;
    border-radius: 25px;
    font-weight: bold;
    padding: 10px 30px;
}
.btn-info {
    background: linear-gradient(135deg, #ff9acb, #ff6fa5);
    border: none;
    border-radius: 20px;
    color: white;
    font-weight: bold;
}
</style>

<div class="container">

<div class="panel">
<div class="panel-heading">
    <h4>Tambah Penjualan Baru  LuxeWear Market</h4>
</div>

<div class="panel-body">
<div class="col-md-8 col-md-offset-2">

<a href="penjualan.php" class="btn btn-sm btn-info pull-right">Kembali</a>
<br><br>

<form method="post" action="penjualan_aksi.php">

<!-- KASIR -->
<div class="form-group">
    <label>Kasir</label>
    <select class="form-control" name="user_id" required>
        <option value="">- Pilih Kasir -</option>
        <?php
        $data = mysqli_query($koneksi,"SELECT * FROM user");
        while($d = mysqli_fetch_array($data)){
        ?>
        <option value="<?php echo $d['user_id']; ?>">
            <?php echo $d['user_nama']; ?>
        </option>
        <?php } ?>
    </select>
</div>

<!-- TANGGAL -->
<div class="form-group">
    <label>Tanggal Penjualan</label>
    <input type="date" class="form-control" name="tgl_jual" required>
</div>

<br>

<table class="table table-bordered table-striped">
<tr>
    <th>Kategori</th>
    <th>Nama Barang</th>
    <th>Stok</th>
    <th>Harga</th>
    <th>Jumlah</th>
    <th>Subtotal</th>
</tr>

<?php for($i=0; $i<5; $i++){ ?>
<tr>

<td>
    <input type="text" class="form-control kategori" readonly>
</td>

<td>
    <select class="form-control barang" name="id_barang[]">
        <option value="">- Pilih Barang -</option>
        <?php
        $barang = mysqli_query($koneksi,"SELECT * FROM barang");
        while($b = mysqli_fetch_array($barang)){
        ?>
        <option 
            value="<?php echo $b['id_barang']; ?>"
            data-stok="<?php echo $b['stok']; ?>"
            data-kategori="<?php echo $b['kategori']; ?>"
            data-harga="<?php echo $b['harga_jual']; ?>">
            <?php echo $b['nama_barang']; ?>
        </option>
        <?php } ?>
    </select>
</td>

<td>
    <input type="number" class="form-control stok" readonly>
</td>

<td>
    <input type="number" class="form-control harga" readonly>
</td>

<td>
    <input type="number" class="form-control jumlah" name="jumlah[]" min="1">
</td>

<td>
    <input type="number" class="form-control subtotal" readonly>
</td>

</tr>
<?php } ?>
</table>

<div class="text-center">
    <input type="submit" class="btn btn-primary" value="Simpan Penjualan">
</div>

</form>
</div>
</div>
</div>

</div>

<script>
document.querySelectorAll('.barang').forEach(function(select){
    select.addEventListener('change', function(){

        let stok = this.options[this.selectedIndex].getAttribute('data-stok');
        let kategori = this.options[this.selectedIndex].getAttribute('data-kategori');
        let harga = this.options[this.selectedIndex].getAttribute('data-harga');

        let row = this.closest('tr');

        row.querySelector('.stok').value = stok ? stok : 0;
        row.querySelector('.kategori').value = kategori ? kategori : '';
        row.querySelector('.harga').value = harga ? harga : 0;

        hitungSubtotal(row);
    });
});

document.querySelectorAll('.jumlah').forEach(function(input){
    input.addEventListener('input', function(){
        let row = this.closest('tr');
        hitungSubtotal(row);
    });
});

function hitungSubtotal(row){

    let harga = row.querySelector('.harga').value || 0;
    let jumlah = row.querySelector('.jumlah').value || 0;

    row.querySelector('.subtotal').value = harga * jumlah;
}
</script>

<?php include 'footer.php'; ?>
