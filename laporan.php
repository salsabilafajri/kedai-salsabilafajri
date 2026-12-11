
<?php
require_once 'koneksi.php';
hanyaRole(['Owner']);

$mulai=$_GET['mulai']??date('Y-m-01');
$akhir=$_GET['akhir']??date('Y-m-d');

if(!preg_match('/^\d{4}-\d{2}-\d{2}$/',$mulai) ||
   !preg_match('/^\d{4}-\d{2}-\d{2}$/',$akhir) ||
   $mulai>$akhir){
    die("Periode laporan tidak valid. <a href='laporan.php'>Kembali</a>");
}

$stmt=mysqli_prepare($koneksi,"
SELECT COUNT(*) AS jumlah,COALESCE(SUM(total_bayar),0) AS omzet
FROM transaksi
WHERE tanggal_transaksi>=? AND tanggal_transaksi<?");
$batas=date('Y-m-d',strtotime($akhir.' +1 day'));
mysqli_stmt_bind_param($stmt,"ss",$mulai,$batas);
mysqli_stmt_execute($stmt);
$ringkasan=mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

$stmt=mysqli_prepare($koneksi,"
SELECT transaksi.*,users.nama AS kasir
FROM transaksi
JOIN users ON transaksi.kasir_id=users.id
WHERE tanggal_transaksi>=? AND tanggal_transaksi<?
ORDER BY tanggal_transaksi DESC");
mysqli_stmt_bind_param($stmt,"ss",$mulai,$batas);
mysqli_stmt_execute($stmt);
$data=mysqli_stmt_get_result($stmt);

$stmt=mysqli_prepare($koneksi,"
SELECT menus.nama_menu,SUM(detail_transaksis.jumlah) AS terjual,
SUM(detail_transaksis.subtotal) AS pendapatan
FROM detail_transaksis
JOIN transaksi ON detail_transaksis.transaksi_id=transaksi.id
JOIN menus ON detail_transaksis.menu_id=menus.id
WHERE transaksi.tanggal_transaksi>=? AND transaksi.tanggal_transaksi<?
GROUP BY menus.id,menus.nama_menu
ORDER BY terjual DESC");
mysqli_stmt_bind_param($stmt,"ss",$mulai,$batas);
mysqli_stmt_execute($stmt);
$produk=mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Laporan Penjualan</title>
<style>
*{box-sizing:border-box;font-family:Arial}
body{background:#f7f2ef;color:#554740}
.container{width:94%;max-width:1100px;margin:35px auto}
.box{background:white;padding:25px;border-radius:15px;margin-bottom:20px}
.ringkasan{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px}
.card{background:#eee2dc;padding:22px;border-radius:12px}
table{width:100%;border-collapse:collapse}
th,td{padding:12px;text-align:center;border-bottom:1px solid #eee}
th{background:#eee2dc}
input{padding:10px;border:1px solid #ddd;border-radius:7px}
button,.btn{background:#9b7d70;color:white;border:0;padding:11px 16px;border-radius:8px;text-decoration:none;cursor:pointer}
.wrap{overflow-x:auto}
@media print{.no-print{display:none!important}body{background:white}}
</style>
</head>
<body>
<div class="container">
<div class="box">
<h2>Laporan Penjualan Kedai Salsabilafajri</h2>
<p>Rekapitulasi transaksi dan pendapatan kedai.</p>

<div class="no-print">
<a href="index.php" class="btn">Kembali</a>
<form method="GET" style="margin-top:20px">
<label>Dari tanggal</label>
<input type="date" name="mulai" value="<?= htmlspecialchars($mulai) ?>" required>
<label>Sampai tanggal</label>
<input type="date" name="akhir" value="<?= htmlspecialchars($akhir) ?>" required>
<button type="submit">Tampilkan</button>
<button type="button" onclick="window.print()">Cetak Laporan</button>
</form>
</div>
</div>

<div class="ringkasan">
<div class="card">
<h3>Total Transaksi</h3>
<h2><?= $ringkasan['jumlah'] ?></h2>
</div>
<div class="card">
<h3>Total Omzet</h3>
<h2>Rp <?= number_format($ringkasan['omzet'],0,',','.') ?></h2>
</div>
</div>

<div class="box">
<h3>Daftar Penjualan</h3>
<div class="wrap">
<table>
<tr><th>No</th><th>Kode</th><th>Pelanggan</th><th>Kasir</th><th>Total</th><th>Tanggal</th></tr>
<?php $no=1;while($d=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($d['kode_transaksi']) ?></td>
<td><?= htmlspecialchars($d['nama_pelanggan']) ?></td>
<td><?= htmlspecialchars($d['kasir']) ?></td>
<td>Rp <?= number_format($d['total_bayar'],0,',','.') ?></td>
<td><?= date('d-m-Y H:i',strtotime($d['tanggal_transaksi'])) ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>

<div class="box">
<h3>Produk Terlaris</h3>
<div class="wrap">
<table>
<tr><th>No</th><th>Nama Menu</th><th>Jumlah Terjual</th><th>Pendapatan</th></tr>
<?php $no=1;while($p=mysqli_fetch_assoc($produk)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($p['nama_menu']) ?></td>
<td><?= $p['terjual'] ?></td>
<td>Rp <?= number_format($p['pendapatan'],0,',','.') ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>
</div>
</body>
</html>
