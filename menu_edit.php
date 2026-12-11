
<?php
require_once 'koneksi.php';
hanyaRole(['Owner','Admin']);

$id=(int)($_GET['id']??0);
$q=mysqli_query($koneksi,"SELECT * FROM menus WHERE id=$id");
$m=mysqli_fetch_assoc($q);

if(!$m){die("Menu tidak ditemukan");}

$error='';

if(isset($_POST['simpan'])){
    $nama=trim($_POST['nama_menu']);
    $kategori=$_POST['kategori'];
    $harga=(int)$_POST['harga'];
    $stok=(int)$_POST['stok'];
    $gambar=$m['gambar'];

    if($nama=='' || $harga<0 || $stok<0 || !in_array($kategori,['Kopi','Non-Kopi','Makanan'])){
        $error="Data tidak valid!";
    } else {
        if(!empty($_FILES['gambar']['name'])){
            $ext=strtolower(pathinfo($_FILES['gambar']['name'],PATHINFO_EXTENSION));
            if(!in_array($ext,['jpg','jpeg','png','webp']) || $_FILES['gambar']['size']>2097152){
                $error="Format gambar tidak sesuai atau ukuran lebih dari 2 MB!";
            } else {
                $baru=uniqid('menu_').'.'.$ext;
                if(move_uploaded_file($_FILES['gambar']['tmp_name'],'uploads/'.$baru)){
                    if($gambar && file_exists('uploads/'.$gambar)) unlink('uploads/'.$gambar);
                    $gambar=$baru;
                } else {
                    $error="Upload gambar gagal!";
                }
            }
        }

        if($error==''){
            $stmt=mysqli_prepare($koneksi,"UPDATE menus SET nama_menu=?,kategori=?,harga=?,stok=?,gambar=? WHERE id=?");
            mysqli_stmt_bind_param($stmt,"ssiisi",$nama,$kategori,$harga,$stok,$gambar,$id);
            mysqli_stmt_execute($stmt);
            header("Location: menu.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Menu</title>
<style>
*{box-sizing:border-box;font-family:Arial}
body{background:#f7f2ef;color:#554740}
.form{background:white;width:90%;max-width:500px;margin:40px auto;padding:30px;border-radius:18px}
input,select{width:100%;padding:12px;margin:9px 0 17px;border:1px solid #ddd;border-radius:8px}
button,.back{padding:12px 20px;background:#9b7d70;color:white;border:0;border-radius:8px;text-decoration:none;cursor:pointer}
img{width:100px;height:90px;object-fit:cover}
</style>
</head>
<body>
<div class="form">
<h2>Edit Menu</h2>
<?php if($error): ?><p style="color:red"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="POST" enctype="multipart/form-data">
<label>Nama Menu</label>
<input type="text" name="nama_menu" value="<?= htmlspecialchars($m['nama_menu']) ?>" required>
<label>Kategori</label>
<select name="kategori">
<?php foreach(['Kopi','Non-Kopi','Makanan'] as $k): ?>
<option value="<?= $k ?>" <?= $m['kategori']==$k?'selected':'' ?>><?= $k ?></option>
<?php endforeach; ?>
</select>
<label>Harga</label>
<input type="number" name="harga" value="<?= $m['harga'] ?>" min="0" required>
<label>Stok</label>
<input type="number" name="stok" value="<?= $m['stok'] ?>" min="0" required>
<label>Gambar Sekarang</label><br>
<?php if($m['gambar']): ?><img src="uploads/<?= htmlspecialchars($m['gambar']) ?>"><?php endif; ?>
<label>Ganti Gambar</label>
<input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
<button name="simpan">Simpan Perubahan</button>
<a href="menu.php" class="back">Kembali</a>
</form>
</div>
</body>
</html>
