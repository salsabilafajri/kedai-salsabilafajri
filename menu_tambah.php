
<?php
require_once 'koneksi.php';
hanyaRole(['Owner','Admin']);

$error = '';

if(isset($_POST['simpan'])){
    $nama = trim($_POST['nama_menu']);
    $kategori = $_POST['kategori'];
    $harga = (int)$_POST['harga'];
    $stok = (int)$_POST['stok'];
    $gambar = '';

    if($nama=='' || $harga<=0 || $stok<0){
        $error="Nama menu harus diisi, harga harus lebih dari 0, dan stok tidak boleh negatif!";
    } elseif(!in_array($kategori,['Kopi','Non-Kopi','Makanan'])){
        $error="Kategori tidak valid!";
    } else {
        if(!is_dir('uploads')){
            mkdir('uploads',0777,true);
        }

        if(!empty($_FILES['gambar']['name'])){
            $ext = strtolower(pathinfo($_FILES['gambar']['name'],PATHINFO_EXTENSION));
            $allowed = ['jpg','jpeg','png','webp'];

            if(!in_array($ext,$allowed) || $_FILES['gambar']['size']>2*1024*1024){
                $error="Gambar harus JPG, PNG, atau WEBP maksimal 2 MB!";
            } elseif(getimagesize($_FILES['gambar']['tmp_name']) === false){
                $error="File yang dipilih bukan gambar yang valid!";
            } else {
                $gambar = uniqid('menu_').'.'.$ext;

                if(!move_uploaded_file($_FILES['gambar']['tmp_name'],'uploads/'.$gambar)){
                    $error="Gagal mengupload gambar!";
                }
            }
        }

        if($error==''){
            $stmt=mysqli_prepare($koneksi,"INSERT INTO menus (nama_menu,kategori,harga,stok,gambar) VALUES (?,?,?,?,?)");
            mysqli_stmt_bind_param($stmt,"ssiis",$nama,$kategori,$harga,$stok,$gambar);

            if(mysqli_stmt_execute($stmt)){
                header("Location: menu.php");
                exit;
            } else {
                $error="Gagal menyimpan menu!";
                if($gambar!='' && file_exists('uploads/'.$gambar)){
                    unlink('uploads/'.$gambar);
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Tambah Menu</title>

<style>
*{box-sizing:border-box;font-family:Arial}
body{margin:0;background:#f7f2ef;color:#554740}
.form{background:white;width:90%;max-width:500px;margin:40px auto;padding:30px;border-radius:18px;box-shadow:0 5px 20px #0001}
h2{text-align:center;color:#8b6f63}
label{font-weight:bold}
input,select{width:100%;padding:12px;margin:9px 0 17px;border:1px solid #ddd;border-radius:8px}
button,.back{display:inline-block;padding:12px 20px;background:#9b7d70;color:white;border:0;border-radius:8px;text-decoration:none;cursor:pointer}
.preview{width:100%;height:220px;object-fit:cover;border-radius:12px;margin:5px 0 17px;display:none}
.error{background:#ffe6e6;color:#b00020;padding:10px;border-radius:8px;margin-bottom:15px}
</style>
</head>
<body>

<div class="form">
<h2>Tambah Menu Kedai</h2>

<?php if($error): ?>
<div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

<label>Nama Menu</label>
<input type="text" name="nama_menu" placeholder="Contoh: Nasi Goreng" required>

<label>Kategori</label>
<select name="kategori" required>
<option value="">Pilih Kategori</option>
<option value="Kopi">Kopi</option>
<option value="Non-Kopi">Non-Kopi</option>
<option value="Makanan">Makanan</option>
</select>

<label>Harga</label>
<input type="number" name="harga" min="1" placeholder="Contoh: 15000" required>

<label>Stok</label>
<input type="number" name="stok" min="0" placeholder="Contoh: 20" required>

<label>Gambar Menu</label>
<input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" id="gambar">

<img id="preview" class="preview" alt="Preview gambar menu">

<button type="submit" name="simpan">Simpan Menu</button>
<a href="menu.php" class="back">Kembali</a>

</form>
</div>

<script>
document.getElementById('gambar').addEventListener('change',function(){
    const file=this.files[0];
    const preview=document.getElementById('preview');

    if(file){
        preview.src=URL.createObjectURL(file);
        preview.style.display='block';
    }else{
        preview.style.display='none';
    }
});
</script>

</body>
</html>
