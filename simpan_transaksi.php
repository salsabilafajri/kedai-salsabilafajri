
<?php
require_once 'koneksi.php';
hanyaRole(['Owner','Kasir']);

if($_SERVER['REQUEST_METHOD']!='POST'){
    header("Location: transaksi.php");
    exit;
}

$nama=trim($_POST['nama_pelanggan']??'');
$menu_id=$_POST['menu_id']??[];
$jumlah=$_POST['jumlah']??[];

if($nama=='' || count($menu_id)==0 || count($menu_id)!=count($jumlah)){
    die("Data transaksi tidak lengkap. <a href='transaksi.php'>Kembali</a>");
}

if(count($menu_id)>50){
    die("Jumlah item terlalu banyak.");
}

$items=[];

foreach($menu_id as $i=>$id){
    $id=(int)$id;
    $qty=(int)($jumlah[$i]??0);

    if($id<=0 || $qty<=0){
        die("Menu atau jumlah tidak valid. <a href='transaksi.php'>Kembali</a>");
    }

    if(!isset($items[$id])) $items[$id]=0;
    $items[$id]+=$qty;
}

mysqli_begin_transaction($koneksi);

try{
    $total=0;
    $rincian=[];

    foreach($items as $id=>$qty){
        $stmt=mysqli_prepare($koneksi,"SELECT * FROM menus WHERE id=? FOR UPDATE");
        mysqli_stmt_bind_param($stmt,"i",$id);
        mysqli_stmt_execute($stmt);
        $hasil=mysqli_stmt_get_result($stmt);
        $menu=mysqli_fetch_assoc($hasil);

        if(!$menu) throw new Exception("Menu tidak ditemukan.");

        if($menu['stok']<$qty){
            throw new Exception("Stok ".$menu['nama_menu']." tidak mencukupi. Stok tersedia: ".$menu['stok']);
        }

        $subtotal=$menu['harga']*$qty;
        $total+=$subtotal;

        $rincian[]=[
            'id'=>$id,
            'harga'=>$menu['harga'],
            'jumlah'=>$qty,
            'subtotal'=>$subtotal
        ];
    }

    $kode='TRX-'.date('Ymd').'-'.strtoupper(bin2hex(random_bytes(3)));
    $kasir=$_SESSION['user_id'];

    $stmt=mysqli_prepare($koneksi,
        "INSERT INTO transaksi (kode_transaksi,nama_pelanggan,kasir_id,total_bayar)
         VALUES (?,?,?,?)");
    mysqli_stmt_bind_param($stmt,"ssii",$kode,$nama,$kasir,$total);
    mysqli_stmt_execute($stmt);

    $transaksi_id=mysqli_insert_id($koneksi);

    foreach($rincian as $d){
        $stmt=mysqli_prepare($koneksi,
            "INSERT INTO detail_transaksis
            (transaksi_id,menu_id,harga_satuan,jumlah,subtotal)
            VALUES (?,?,?,?,?)");

        mysqli_stmt_bind_param($stmt,"iiiii",
            $transaksi_id,$d['id'],$d['harga'],$d['jumlah'],$d['subtotal']);
        mysqli_stmt_execute($stmt);

        $stmt=mysqli_prepare($koneksi,
            "UPDATE menus SET stok=stok-? WHERE id=? AND stok>=?");
        mysqli_stmt_bind_param($stmt,"iii",$d['jumlah'],$d['id'],$d['jumlah']);
        mysqli_stmt_execute($stmt);

        if(mysqli_stmt_affected_rows($stmt)!=1){
            throw new Exception("Gagal memperbarui stok.");
        }
    }

    mysqli_commit($koneksi);

    header("Location: detail.php?id=".$transaksi_id);
    exit;

}catch(Throwable $e){
    mysqli_rollback($koneksi);
    echo "<h3>Transaksi gagal!</h3>";
    echo htmlspecialchars($e->getMessage());
    echo "<br><br><a href='transaksi.php'>Kembali ke Transaksi</a>";
}
?>
