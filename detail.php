
<?php
require_once 'koneksi.php';
hanyaRole(['Owner','Kasir']);

$id=(int)($_GET['id']??0);

$stmt=mysqli_prepare($koneksi,"
SELECT transaksi.*,users.nama AS kasir
FROM transaksi
JOIN users ON transaksi.kasir_id=users.id
WHERE transaksi.id=?");
mysqli_stmt_bind_param($stmt,"i",$id);
mysqli_stmt_execute($stmt);
$nota=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if(!$nota) die("Nota tidak ditemukan.");

$data=mysqli_query($koneksi,"
SELECT detail_transaksis.*,menus.nama_menu
FROM detail_transaksis
JOIN menus ON detail_transaksis.menu_id=menus.id
WHERE detail_transaksis.transaksi_id=$id");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Nota</title>
<style>
*{box-sizing:border-box;font-family:Arial}
body{background:#f7f2ef;color:#554740}
.nota{background:white;width:90%;max-width:500px;margin:35px auto;padding:30px;border-radius:15px}
h2,h3{text-align:center}
.center{text-align:center}
table{width:100%;border-collapse:collapse;margin-top:20px}
td{padding:10px 3px;border-bottom:1px dashed #ddd}
.total{font-weight:bold;font-size:19px}
.btn{display:inline-block;background:#9b7d70;color:white;padding:11px 18px;text-decoration:none;border:0;border-radius:8px;cursor:pointer;margin:5px}
@media print{
body{background:white}
.nota{box-shadow:none;margin:0 auto;width:100%}
.no-print{display:none!important}
}
</style>
</head>
<body>
<div class="nota">
<div class="center">
<h2>Kedai Salsabilafajri</h2>
<p>Terima kasih telah berkunjung!</p>
<hr>
</div>

<p>Kode: <?= htmlspecialchars($nota['kode_transaksi']) ?></p>
<p>Pelanggan: <?= htmlspecialchars($nota['nama_pelanggan']) ?></p>
<p>Kasir: <?= htmlspecialchars($nota['kasir']) ?></p>
<p>Tanggal: <?= date('d-m-Y H:i',strtotime($nota['tanggal_transaksi'])) ?></p>

<table>
<tr>
<td><b>Menu</b></td>
<td><b>Qty</b></td>
<td><b>Subtotal</b></td>
</tr>
<?php while($d=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= htmlspecialchars($d['nama_menu']) ?><br>
<small>Rp <?= number_format($d['harga_satuan'],0,',','.') ?></small></td>
<td><?= $d['jumlah'] ?></td>
<td>Rp <?= number_format($d['subtotal'],0,',','.') ?></td>
</tr>
<?php endwhile; ?>
</table>

<p class="total">Total Bayar: Rp <?= number_format($nota['total_bayar'],0,',','.') ?></p>
<hr>
<p class="center">Terima kasih dan sampai jumpa kembali.</p>

<div class="center no-print">
<button class="btn" onclick="window.print()">Cetak Struk</button>
<a href="riwayat.php" class="btn">Kembali</a>
</div>
</div>
</body>
</html>
