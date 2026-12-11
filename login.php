
<?php
require_once 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $password = $_POST['password'];
    $role = $_POST['role'] ?? '';

    if (!in_array($role, ['Owner', 'Admin', 'Kasir'])) {
        $error = "Silakan pilih hak akses terlebih dahulu!";
    } else {
        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
        $user = mysqli_fetch_assoc($query);

        if ($user && password_verify($password, $user['password']) && $user['role'] == $role) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nama'] = $user['nama'];
            $_SESSION['role'] = $user['role'];

            header("Location: index.php");
            exit;
        } else {
            $error = "Username, password, atau hak akses salah!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login Kedai Salsabilafajri</title>

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
    font-family: 'DM Sans', sans-serif;
}

body {
    margin: 0;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 15px;
    color: #654d42;
    background:
        radial-gradient(circle at 8% 15%, #f4dedd, transparent 30%),
        radial-gradient(circle at 90% 85%, #ead7c9, transparent 30%),
        #faf5f0;
}

.login {
    width: 100%;
    max-width: 550px;
    padding: 35px;
    background: #fffdfb;
    border: 1px solid #f0e3dc;
    border-radius: 25px;
    box-shadow: 0 18px 50px rgba(91,65,49,.10);
    position: relative;
}

.login::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    border-radius: 25px 25px 0 0;
    background: linear-gradient(90deg,#d6a49e,#ead0bd,#d6a49e);
}

.logo {
    text-align: center;
    margin-bottom: 25px;
}

.logo-icon {
    width: 65px;
    height: 65px;
    background: #f7e7e2;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 0 auto 12px;
    font-size: 32px;
}

h2 {
    font-family: 'Playfair Display', serif;
    font-size: 28px;
    color: #896454;
    margin: 0 0 10px;
}

.deskripsi {
    font-size: 13px;
    color: #a28d82;
    line-height: 1.8;
    margin: 0;
}

hr {
    border: 0;
    border-top: 1px solid #f0e5df;
    margin: 24px 0;
}

.judul {
    font-weight: 700;
    font-size: 14px;
    margin-bottom: 15px;
    color: #715547;
}

.role-container {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 12px;
}

.role-card {
    border: 1px solid #efdfd7;
    border-radius: 18px;
    padding: 15px 8px;
    text-align: center;
    cursor: pointer;
    background: #fffaf7;
    transition: .25s;
    position: relative;
}

.role-card:hover {
    transform: translateY(-5px);
    border-color: #d7aaa1;
    box-shadow: 0 8px 20px rgba(111,77,54,.10);
}

.role-card.active {
    background: #fff0ed;
    border: 1.5px solid #d19a91;
    box-shadow: 0 5px 15px rgba(111,77,54,.10);
}

.role-card.active::after {
    content: "✓";
    position: absolute;
    top: 8px;
    right: 8px;
    width: 21px;
    height: 21px;
    border-radius: 50%;
    background: #c58c83;
    color: white;
    font-size: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
}

.role-card input {
    display: none;
}

.gambar-role {
    width: 100%;
    height: 105px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.gambar-role svg {
    width: 105px;
    height: 105px;
    transition: .3s;
}

.role-card:hover svg {
    transform: scale(1.09) rotate(-3deg);
}

.role-card h3 {
    font-size: 14px;
    margin: 8px 0;
    color: #60483e;
}

.role-card p {
    font-size: 10px;
    color: #a18b80;
    line-height: 1.5;
    margin: 0;
}

label {
    font-size: 13px;
    font-weight: 700;
}

.input-login {
    display: block;
    width: 100%;
    padding: 14px 15px;
    margin: 8px 0 18px;
    border: 1px solid #eadbd3;
    border-radius: 11px;
    background: #fffaf8;
    outline: none;
    font-size: 13px;
    color: #594333;
}

.input-login:focus {
    border-color: #d19a91;
    background: white;
    box-shadow: 0 0 0 3px #d19a9118;
}

button {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg,#b58c7c,#936c5b);
    color: white;
    border: none;
    border-radius: 11px;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    transition: .25s;
}

button:hover {
    background: #89604f;
    transform: translateY(-2px);
}

.btn-utama {
    display: block;
    width: 100%;
    padding: 14px;
    margin-top: 12px;
    background: #f5e7e1;
    color: #725448;
    text-align: center;
    text-decoration: none;
    border-radius: 11px;
    font-size: 13px;
    font-weight: 700;
    border: 1px solid #ead5cb;
    transition: .2s;
}

.btn-utama:hover {
    background: #eddbd2;
}

.error {
    background: #fff0ed;
    color: #b44e42;
    padding: 12px;
    border-radius: 9px;
    margin-bottom: 16px;
    text-align: center;
    font-size: 13px;
}

.footer {
    text-align: center;
    color: #aa978b;
    font-size: 11px;
    line-height: 1.9;
    margin-top: 24px;
}

.footer span {
    color: #896454;
    font-weight: 700;
}

@media(max-width:450px) {
    .login {
        padding: 25px 17px;
    }

    .role-container {
        gap: 7px;
    }

    .role-card {
        padding: 12px 4px;
    }

    .gambar-role {
        height: 75px;
    }

    .gambar-role svg {
        width: 75px;
        height: 75px;
    }

    .role-card h3 {
        font-size: 12px;
    }

    .role-card p {
        font-size: 9px;
    }

    h2 {
        font-size: 24px;
    }
}
</style>
</head>

<body>

<div class="login">

    <div class="logo">
        <div class="logo-icon">☕</div>
        <h2>Kedai Salsabilafajri</h2>
        <p class="deskripsi">
            Selamat Datang di Sistem Informasi Kasir<br>
            Silakan pilih akun untuk melanjutkan
        </p>
    </div>

    <hr>

    <form method="POST">

        <div class="judul">♡ Pilih Hak Akses</div>

        <div class="role-container">

            <!-- OWNER -->
            <label class="role-card" onclick="pilihRole(this)">
                <input type="radio" name="role" value="Owner" required>

                <div class="gambar-role">
                    <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="60" cy="60" r="53" fill="#fce9e3"/>
                        <circle cx="60" cy="43" r="23" fill="#e9b998"/>
                        <path d="M37 43 Q34 12 61 17 Q88 14 84 47 L78 32 Q60 18 43 34Z" fill="#60443b"/>
                        <path d="M37 42 Q32 57 43 62 L43 38Z M83 39 L82 60 Q93 47 83 29Z" fill="#60443b"/>
                        <circle cx="51" cy="46" r="2.5" fill="#49342e"/>
                        <circle cx="69" cy="46" r="2.5" fill="#49342e"/>
                        <path d="M54 55 Q60 61 67 55" fill="none" stroke="#a76c62" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="46" cy="53" r="4" fill="#e99c99" opacity=".7"/>
                        <circle cx="74" cy="53" r="4" fill="#e99c99" opacity=".7"/>
                        <path d="M48 68 L72 68 L78 78 L91 105 L29 105 L42 78Z" fill="#a98270"/>
                        <path d="M48 69 L60 82 L72 69 L77 105 L43 105Z" fill="#fff6ee"/>
                        <path d="M49 68 L60 82 L71 68" fill="none" stroke="#d7b3a0" stroke-width="2"/>
                        <path d="M50 20 Q60 8 70 20 Q60 26 50 20Z" fill="#e7a4a0"/>
                        <circle cx="60" cy="19" r="4" fill="#f4c6b9"/>
                    </svg>
                </div>

                <h3>Owner</h3>
                <p>Pimpinan dan pengawas kedai</p>
            </label>

            <!-- ADMIN -->
            <label class="role-card" onclick="pilihRole(this)">
                <input type="radio" name="role" value="Admin" required>

                <div class="gambar-role">
                    <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="60" cy="60" r="53" fill="#fff0d9"/>
                        <path d="M31 44 Q32 16 61 18 Q90 17 88 47 L81 37 Q62 20 39 39Z" fill="#704c38"/>
                        <circle cx="60" cy="46" r="22" fill="#f0c5a4"/>
                        <path d="M39 43 Q37 23 58 24 Q79 21 82 44 L78 35 Q57 29 43 40Z" fill="#704c38"/>
                        <circle cx="51" cy="48" r="2.5" fill="#49342e"/>
                        <circle cx="69" cy="48" r="2.5" fill="#49342e"/>
                        <path d="M54 56 Q60 61 66 56" fill="none" stroke="#a76c62" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="46" cy="55" r="4" fill="#ec9f9d" opacity=".7"/>
                        <circle cx="74" cy="55" r="4" fill="#ec9f9d" opacity=".7"/>
                        <path d="M48 69 L72 69 L84 82 L93 105 L27 105 L36 82Z" fill="#c69a55"/>
                        <path d="M49 69 L60 82 L71 69 L77 105 L43 105Z" fill="#fff6e9"/>
                        <rect x="51" y="83" width="18" height="15" rx="2" fill="#f2d7a8"/>
                        <path d="M51 83 L60 90 L69 83" fill="none" stroke="#b98d52" stroke-width="1.5"/>
                        <path d="M49 23 Q60 9 72 23" fill="none" stroke="#d5a15e" stroke-width="5" stroke-linecap="round"/>
                        <circle cx="60" cy="18" r="5" fill="#e6b8a5"/>
                    </svg>
                </div>

                <h3>Admin</h3>
                <p>Mengelola menu dan stok kedai</p>
            </label>

            <!-- KASIR -->
            <label class="role-card" onclick="pilihRole(this)">
                <input type="radio" name="role" value="Kasir" required>

                <div class="gambar-role">
                    <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="60" cy="60" r="53" fill="#f9e3e9"/>
                        <path d="M37 46 Q33 14 61 17 Q90 15 84 49 L79 35 Q61 23 42 37Z" fill="#513c34"/>
                        <circle cx="60" cy="45" r="22" fill="#eab996"/>
                        <path d="M39 43 Q38 24 57 22 Q78 20 82 43 L76 34 Q56 28 43 39Z" fill="#513c34"/>
                        <circle cx="51" cy="47" r="2.5" fill="#49342e"/>
                        <circle cx="69" cy="47" r="2.5" fill="#49342e"/>
                        <path d="M53 55 Q60 63 68 55" fill="none" stroke="#a76c62" stroke-width="2" stroke-linecap="round"/>
                        <circle cx="46" cy="54" r="4" fill="#e99b9b" opacity=".8"/>
                        <circle cx="74" cy="54" r="4" fill="#e99b9b" opacity=".8"/>
                        <path d="M47 69 L73 69 L84 81 L94 105 L26 105 L36 81Z" fill="#a77965"/>
                        <path d="M48 69 L60 82 L72 69 L78 105 L42 105Z" fill="#fff8f0"/>
                        <path d="M45 72 L34 82 L42 89 L51 77Z" fill="#e9c9b8"/>
                        <path d="M75 72 L86 82 L78 89 L69 77Z" fill="#e9c9b8"/>
                        <path d="M51 24 Q60 11 70 23" stroke="#d69c91" stroke-width="5" fill="none" stroke-linecap="round"/>
                        <path d="M54 16 Q60 5 66 16" fill="#e7aaa9"/>
                        <circle cx="60" cy="15" r="5" fill="#e7aaa9"/>
                    </svg>
                </div>

                <h3>Kasir</h3>
                <p>Melayani pesanan pelanggan</p>
            </label>

        </div>

        <hr>

        <div class="judul">♡ Informasi Login</div>

        <?php if($error): ?>
            <div class="error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <label>Username</label>
        <input
            class="input-login"
            type="text"
            name="username"
            placeholder="Masukkan username"
            required
        >

        <label>Password</label>
        <input
            class="input-login"
            type="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <button type="submit" name="login">
            LOGIN SEKARANG →
        </button>

    </form>

    <a href="../index.php" class="btn-utama">
        ← Kembali ke Halaman Utama
    </a>

    <div class="footer">
        <span>Kedai Salsabilafajri</span><br>
        © 2026 Sistem Informasi Kasir
    </div>

</div>

<script>
function pilihRole(card) {
    document.querySelectorAll('.role-card').forEach(function(item) {
        item.classList.remove('active');
    });

    card.classList.add('active');
    card.querySelector('input').checked = true;
}
</script>

</body>
</html>
