
<?php
require_once 'koneksi.php';
hanyaRole(['Owner','Admin']);

$id=(int)($_GET['id']??0);

$cek=mysqli_query($koneksi,"SELECT gambar FROM menus WHERE id=$id");
$m=mysqli_fetch_assoc($cek);

if($m){
    $dipakai=mysqli_query($koneksi,"SELECT id FROM detail_transaksis WHERE menu_id=$id LIMIT 1");

    if(mysqli_num_rows($dipakai)>0){
        die("Menu sudah pernah digunakan dalam transaksi dan tidak dapat dihapus. <a href='menu.php'>Kembali</a>");
    }

    mysqli_query($koneksi,"DELETE FROM menus WHERE id=$id");

    if($m['gambar'] && file_exists('uploads/'.$m['gambar'])){
        unlink('uploads/'.$m['gambar']);
    }
}

header("Location: menu.php");
exit;
?>
