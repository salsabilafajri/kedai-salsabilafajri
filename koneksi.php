
<?php
session_start();

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "db_kedai_salsabilafajri"
);

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}

// Membuat akun awal jika belum tersedia
$akun = [
    ['Owner Kedai','owner','Owner'],
    ['Admin Kedai','admin','Admin'],
    ['Kasir Kedai','kasir','Kasir']
];

foreach ($akun as $a) {
    $cek = mysqli_query($koneksi,
        "SELECT id FROM users WHERE username='$a[1]'");

    if (mysqli_num_rows($cek) == 0) {
        $password = password_hash("123456", PASSWORD_DEFAULT);
        $nama = $a[0];
        $username = $a[1];
        $role = $a[2];

        mysqli_query($koneksi,
            "INSERT INTO users (nama,username,password,role)
             VALUES ('$nama','$username','$password','$role')");
    }
}

function wajibLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}

function hanyaRole($roles) {
    wajibLogin();

    if (!in_array($_SESSION['role'], $roles)) {
        header("Location: index.php");
        exit;
    }
}
?>
