
<?php
require_once 'koneksi.php';
hanyaRole(['Owner','Kasir']);

$data=mysqli_query($koneksi,"
SELECT transaksi.*,users.nama AS nama_kasir
FROM transaksi
JOIN users ON transaksi.kasir_id=users.id
ORDER BY transaksi.id DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Riwayat Transaksi</title>
<style>
*{box-sizing:border-box;font-family:Arial}
body{background:#f7f2ef;color:#554740}
.container{width:95%;max-width:1100px;margin:35px auto;background:white;padding:25px;border-radius:17px}
table{width:100%;border-collapse:collapse}
th,td{padding:13px;text-align:center;border-bottom:1px solid #eee}
th{background:#eee2dc}
.btn{display:inline-block;background:#9b7d70;color:white;padding:9px 13px;border-radius:7px;text-decoration:none}
.wrap{overflow-x:auto}
</style>
</head>
<body>
<div class="container">
<h2>Riwayat Transaksi Kedai Salsabilafajri</h2>
<a href="index.php" class="btn">Kembali</a>
<br><br>
<div class="wrap">
<table>
<tr>
<th>No</th><th>Kode Transaksi</th><th>Pelanggan</th><th>Kasir</th><th>Total</th><th>Tanggal</th><th>Detail</th>
</tr>
<?php $no=1;while($d=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= htmlspecialchars($d['kode_transaksi']) ?></td>
<td><?= htmlspecialchars($d['nama_pelanggan']) ?></td>
<td><?= htmlspecialchars($d['nama_kasir']) ?></td>
<td>Rp <?= number_format($d['total_bayar'],0,',','.') ?></td>
<td><?= date('d-m-Y H:i',strtotime($d['tanggal_transaksi'])) ?></td>
<td><a class="btn" href="detail.php?id=<?= $d['id'] ?>">Lihat Detail</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>
</body>
</html>
