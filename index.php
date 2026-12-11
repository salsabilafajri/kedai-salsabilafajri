
<?php
require_once 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$nama = $_SESSION['nama'];
$role = $_SESSION['role'];

$menu = [];

if ($role == 'Owner') {

    $menu = [
        [
            'nama' => 'Manajemen Menu',
            'deskripsi' => 'Kelola makanan, minuman, harga, gambar dan stok kedai.',
            'link' => 'menu.php',
            'icon' => '🍰',
            'warna' => 'pink'
        ],
        [
            'nama' => 'Transaksi Kasir',
            'deskripsi' => 'Layani pesanan pelanggan dan proses pembayaran.',
            'link' => 'transaksi.php',
            'icon' => '🧋',
            'warna' => 'cream'
        ],
        [
            'nama' => 'Riwayat Transaksi',
            'deskripsi' => 'Melihat daftar transaksi dan detail pesanan.',
            'link' => 'riwayat.php',
            'icon' => '🧾',
            'warna' => 'peach'
        ],
        [
            'nama' => 'Laporan Penjualan',
            'deskripsi' => 'Melihat omzet dan rekap transaksi kedai.',
            'link' => 'laporan.php',
            'icon' => '📊',
            'warna' => 'green'
        ]
    ];

} elseif ($role == 'Admin') {

    $menu = [
        [
            'nama' => 'Manajemen Menu',
            'deskripsi' => 'Kelola makanan, minuman, harga, gambar dan stok kedai.',
            'link' => 'menu.php',
            'icon' => '🍰',
            'warna' => 'pink'
        ]
    ];

} elseif ($role == 'Kasir') {

    $menu = [
        [
            'nama' => 'Transaksi Kasir',
            'deskripsi' => 'Layani pesanan pelanggan dan proses pembayaran.',
            'link' => 'transaksi.php',
            'icon' => '🧋',
            'warna' => 'cream'
        ],
        [
            'nama' => 'Riwayat Transaksi',
            'deskripsi' => 'Melihat daftar transaksi dan detail pesanan.',
            'link' => 'riwayat.php',
            'icon' => '🧾',
            'warna' => 'peach'
        ]
    ];

} else {
    header("Location: logout.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard Kedai Salsabilafajri</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>

* {
    box-sizing: border-box;
    font-family: 'DM Sans', sans-serif;
}

body {
    margin: 0;
    background: #faf5f0;
    color: #59473e;
}

/* HEADER */

.header {
    background: #a88f83;
    padding: 24px 6%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
    flex-wrap: wrap;
    gap: 15px;
}

.brand h2 {
    font-family: 'Playfair Display', serif;
    margin: 0 0 6px;
    font-size: 25px;
}

.brand p {
    margin: 0;
    font-size: 13px;
}

.profil {
    display: flex;
    align-items: center;
    gap: 15px;
}

.profil-info {
    text-align: right;
    font-size: 13px;
    line-height: 1.7;
}

.role {
    background: #f3dfd4;
    color: #79594a;
    padding: 4px 13px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.logout {
    background: #705449;
    color: white;
    text-decoration: none;
    padding: 11px 19px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: bold;
    transition: .3s;
}

.logout:hover {
    background: #523c33;
}

/* CONTAINER */

.container {
    max-width: 1150px;
    margin: 40px auto;
    padding: 0 25px;
}

/* WELCOME */

.welcome {
    background: linear-gradient(120deg,#fffdfb,#f8e8df);
    border: 1px solid #f0e2d9;
    border-radius: 23px;
    padding: 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 35px;
}

.welcome h1 {
    font-family: 'Playfair Display', serif;
    color: #805e4e;
    font-size: 27px;
    margin: 0 0 12px;
}

.welcome p {
    font-size: 13px;
    color: #9c887d;
    line-height: 1.8;
    margin: 0;
}

.welcome-icon {
    width: 110px;
    height: 110px;
    border-radius: 50%;
    background: #f2ded4;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 57px;
    flex-shrink: 0;
}

/* JUDUL */

.judul {
    margin-bottom: 20px;
}

.judul h2 {
    font-family: 'Playfair Display', serif;
    color: #795746;
    margin: 0 0 7px;
    font-size: 23px;
}

.judul p {
    color: #a18e82;
    font-size: 13px;
    margin: 0;
}

/* MENU CARD */

.menu-container {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 20px;
}

.card {
    text-decoration: none;
    color: #59473e;
    background: white;
    padding: 22px 19px;
    border-radius: 20px;
    border: 1px solid #f0e6df;
    box-shadow: 0 5px 18px #59473e09;
    transition: .3s;
    min-height: 230px;
    display: flex;
    flex-direction: column;
}

.card:hover {
    transform: translateY(-7px);
    box-shadow: 0 12px 25px #59473e18;
}

.card-icon {
    width: 75px;
    height: 75px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 42px;
    margin-bottom: 18px;
}

.pink {
    background: #fbe8e7;
}

.cream {
    background: #f8eddb;
}

.peach {
    background: #f8e5dc;
}

.green {
    background: #e9efe2;
}

.card h3 {
    margin: 0 0 9px;
    font-size: 15px;
    color: #604a3e;
}

.card p {
    margin: 0;
    font-size: 12px;
    line-height: 1.7;
    color: #9c8a7e;
}

.card span {
    margin-top: auto;
    padding-top: 15px;
    color: #a7806b;
    font-size: 12px;
    font-weight: bold;
}

/* SLOGAN */

.slogan {
    text-align: center;
    margin: 35px 0 0;
    color: #b69a88;
    font-family: 'Playfair Display', serif;
    font-style: italic;
}

/* FOOTER */

.footer {
    background: #55443e;
    color: #f9eee7;
    text-align: center;
    padding: 23px;
    font-size: 12px;
    line-height: 1.8;
    margin-top: 45px;
}

.footer strong {
    font-family: 'Playfair Display', serif;
    font-size: 16px;
}

/* RESPONSIVE */

@media(max-width:900px) {
    .menu-container {
        grid-template-columns: repeat(2,1fr);
    }
}

@media(max-width:550px) {

    .header {
        padding: 20px;
    }

    .profil {
        width: 100%;
        justify-content: space-between;
    }

    .profil-info {
        text-align: left;
    }

    .container {
        margin: 25px auto;
        padding: 0 15px;
    }

    .welcome {
        padding: 22px;
    }

    .welcome h1 {
        font-size: 21px;
    }

    .welcome-icon {
        width: 70px;
        height: 70px;
        font-size: 35px;
    }

    .menu-container {
        grid-template-columns: repeat(2,1fr);
        gap: 12px;
    }

    .card {
        padding: 15px;
        min-height: 215px;
    }

    .card h3 {
        font-size: 13px;
    }

}

</style>
</head>

<body>

<header class="header">

    <div class="brand">
        <h2>Kedai Salsabilafajri</h2>
        <p>♡ Sistem Informasi Kasir</p>
    </div>

    <div class="profil">

        <div class="profil-info">
            <strong><?= htmlspecialchars($nama) ?></strong><br>
            <span class="role">
                <?= htmlspecialchars($role) ?>
            </span>
        </div>

        <a href="logout.php" class="logout">
            Logout ↗
        </a>

    </div>

</header>

<main class="container">

    <section class="welcome">

        <div>
            <h1>
                Selamat Datang, <?= htmlspecialchars($nama) ?>! ♡
            </h1>

            <p>
                Senang melihat Anda kembali di Kedai Salsabilafajri.<br>
                Anda login sebagai <strong><?= htmlspecialchars($role) ?></strong>.<br>
                Semoga aktivitas hari ini berjalan lancar!
            </p>
        </div>

        <div class="welcome-icon">
            ☕
        </div>

    </section>

    <div class="judul">

        <h2>Menu Dashboard</h2>

        <p>
            Pilih menu yang ingin Anda akses ✨
        </p>

    </div>

    <div class="menu-container">

        <?php foreach ($menu as $item): ?>

        <a href="<?= htmlspecialchars($item['link']) ?>" class="card">

            <div class="card-icon <?= $item['warna'] ?>">
                <?= $item['icon'] ?>
            </div>

            <h3>
                <?= htmlspecialchars($item['nama']) ?>
            </h3>

            <p>
                <?= htmlspecialchars($item['deskripsi']) ?>
            </p>

            <span>
                Buka Menu →
            </span>

        </a>

        <?php endforeach; ?>

    </div>

    <div class="slogan">
        "Good Food, Good Mood" ♡
    </div>

</main>

<footer class="footer">

    <strong>Kedai Salsabilafajri</strong><br>

    © 2026 Sistem Informasi Kasir<br>

    Made with ♡

</footer>

</body>
</html>
