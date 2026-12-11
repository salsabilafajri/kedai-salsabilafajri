
<?php
require_once 'koneksi.php';
hanyaRole(['Owner','Admin']);

$data = mysqli_query($koneksi,"SELECT * FROM menus ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Manajemen Menu</title>
<style>
*{box-sizing:border-box;font-family:Arial}
body{margin:0;background:#f7f2ef;color:#554740}
header{background:#a88f83;color:white;padding:25px 6%}
.container{width:92%;max-width:1100px;margin:30px auto}
.tombol{display:inline-block;background:#9b7d70;color:white;padding:11px 17px;text-decoration:none;border-radius:8px;margin:5px 3px}
table{width:100%;border-collapse:collapse;background:white;border-radius:12px;overflow:hidden}
th,td{padding:13px;text-align:center;border-bottom:1px solid #eee}
th{background:#eee2dc}
img{width:75px;height:65px;object-fit:cover;border-radius:8px}
.edit{background:#65866b}
.hapus{background:#b65b55}
@media(max-width:650px){.table-wrap{overflow-x:auto}}
</style>
</head>
<body>
<header><h2>Kedai Salsabilafajri - Manajemen Menu</h2></header>
<div class="container">
<a href="index.php" class="tombol">Kembali</a>
<a href="menu_tambah.php" class="tombol">+ Tambah Menu</a>

<div class="table-wrap">
<table>
<tr>
<th>No</th><th>Gambar</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Aksi</th>
</tr>
<?php $no=1; while($m=mysqli_fetch_assoc($data)): ?>
<tr>
<td><?= $no++ ?></td>
<td>
<?php if($m['gambar'] && file_exists('uploads/'.$m['gambar'])): ?>
<img src="uploads/<?= htmlspecialchars($m['gambar']) ?>">
<?php else: ?>- <?php endif; ?>
</td>
<td><?= htmlspecialchars($m['nama_menu']) ?></td>
<td><?= htmlspecialchars($m['kategori']) ?></td>
<td>Rp <?= number_format($m['harga'],0,',','.') ?></td>
<td><?= $m['stok'] ?></td>
<td>
<a class="tombol edit" href="menu_edit.php?id=<?= $m['id'] ?>">Edit</a>
<a class="tombol hapus" onclick="return confirm('Hapus menu ini?')" href="menu_hapus.php?id=<?= $m['id'] ?>">Hapus</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</div>
</body>
</html>
