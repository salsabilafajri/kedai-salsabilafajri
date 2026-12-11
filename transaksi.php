
<?php
require_once 'koneksi.php';
hanyaRole(['Owner','Kasir']);

$data = mysqli_query($koneksi, "SELECT * FROM menus WHERE stok > 0 ORDER BY nama_menu");
$menus = [];

while ($m = mysqli_fetch_assoc($data)) {
    $menus[] = $m;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transaksi Kasir - Kedai Salsabilafajri</title>

<style>
* {
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    margin: 0;
    background: #f7f2ef;
    color: #554740;
}

.container {
    width: 92%;
    max-width: 1000px;
    margin: 40px auto;
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(100,75,65,.08);
}

.header {
    margin-bottom: 30px;
}

.header h2 {
    font-size: 26px;
    margin: 0 0 18px;
    color: #554740;
}

.btn {
    display: inline-block;
    background: #9b7d70;
    color: white;
    padding: 11px 20px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 14px;
}

.btn:hover, button:hover {
    opacity: .85;
}

.form-pelanggan {
    margin-bottom: 35px;
}

label {
    display: block;
    font-weight: bold;
    margin-bottom: 12px;
    color: #8b6f63;
}

input, select {
    padding: 13px;
    border: 1px solid #ddd;
    border-radius: 9px;
    font-size: 14px;
    color: #554740;
    background: white;
    outline: none;
}

input:focus, select:focus {
    border-color: #a88f83;
}

.nama {
    width: 100%;
}

h3 {
    margin-bottom: 20px;
    color: #8b6f63;
}

.item {
    display: grid;
    grid-template-columns: 2fr 1fr 1.2fr auto;
    gap: 12px;
    align-items: center;
    background: #fffdfb;
    border: 1px solid #eaded8;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 13px;
}

.item select,
.item input {
    width: 100%;
    min-width: 0;
}

.subtotal {
    font-size: 14px;
    white-space: nowrap;
}

button {
    background: #9b7d70;
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 9px;
    cursor: pointer;
    font-size: 14px;
}

.hapus {
    background: #b65b55;
}

.tambah {
    margin-top: 8px;
}

.total {
    background: #f7f2ef;
    padding: 20px;
    border-radius: 12px;
    font-size: 23px;
    font-weight: bold;
    text-align: right;
    margin: 30px 0;
    color: #8b6f63;
}

.simpan {
    background: #8b6f63;
    padding: 14px 25px;
    font-size: 15px;
    font-weight: bold;
}

@media(max-width: 750px) {
    .container {
        padding: 22px;
        margin: 20px auto;
    }

    .item {
        grid-template-columns: 1fr 1fr;
    }

    .item select {
        grid-column: 1 / 3;
    }

    .subtotal {
        grid-column: 1 / 2;
    }

    .hapus {
        grid-column: 2 / 3;
    }
}

@media(max-width: 400px) {
    .container {
        padding: 16px;
    }

    .header h2 {
        font-size: 21px;
    }

    .item {
        gap: 8px;
        padding: 10px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Transaksi Kedai Salsabilafajri</h2>
        <a href="index.php" class="btn">← Kembali</a>
    </div>

    <form method="POST" action="simpan_transaksi.php" id="formTransaksi">

        <div class="form-pelanggan">
            <label for="nama_pelanggan">Nama Pelanggan</label>
            <input
                type="text"
                name="nama_pelanggan"
                id="nama_pelanggan"
                class="nama"
                placeholder="Masukkan nama pelanggan"
                required
            >
        </div>

        <h3>Daftar Pesanan</h3>

        <div id="daftar"></div>

        <button type="button" class="tambah" onclick="tambahItem()">
            + Tambah Item
        </button>

        <div class="total">
            Total: Rp <span id="total">0</span>
        </div>

        <button type="submit" class="simpan">
            Simpan Transaksi
        </button>

    </form>

</div>

<script>
const menus = <?= json_encode($menus, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

function rupiah(angka) {
    return Number(angka).toLocaleString('id-ID');
}

function tambahItem() {

    let div = document.createElement('div');
    div.className = 'item';

    let select = document.createElement('select');
    select.name = 'menu_id[]';
    select.required = true;

    let pilihan = document.createElement('option');
    pilihan.value = '';
    pilihan.textContent = 'Pilih Menu';
    select.appendChild(pilihan);

    menus.forEach(m => {
        let option = document.createElement('option');
        option.value = m.id;
        option.dataset.harga = m.harga;
        option.dataset.stok = m.stok;
        option.textContent = m.nama_menu + ' - Rp ' + rupiah(m.harga) + ' (Stok ' + m.stok + ')';
        select.appendChild(option);
    });

    select.addEventListener('change', hitung);

    let jumlah = document.createElement('input');
    jumlah.type = 'number';
    jumlah.name = 'jumlah[]';
    jumlah.min = '1';
    jumlah.placeholder = 'Jumlah';
    jumlah.required = true;

    jumlah.addEventListener('input', hitung);

    let subtotal = document.createElement('span');
    subtotal.className = 'subtotal';
    subtotal.innerHTML = 'Subtotal: Rp <b class="nilai">0</b>';

    let hapus = document.createElement('button');
    hapus.type = 'button';
    hapus.className = 'hapus';
    hapus.textContent = 'Hapus';

    hapus.addEventListener('click', function() {
        div.remove();
        hitung();
    });

    div.appendChild(select);
    div.appendChild(jumlah);
    div.appendChild(subtotal);
    div.appendChild(hapus);

    document.getElementById('daftar').appendChild(div);
}

function hitung() {

    let total = 0;

    document.querySelectorAll('.item').forEach(item => {

        let select = item.querySelector('select');
        let jumlahInput = item.querySelector('input');
        let jumlah = Number(jumlahInput.value) || 0;

        let option = select.selectedOptions[0];
        let harga = Number(option.dataset.harga) || 0;
        let stok = Number(option.dataset.stok) || 0;

        jumlahInput.max = stok;

        let subtotal = harga * jumlah;

        item.querySelector('.nilai').textContent = rupiah(subtotal);

        total += subtotal;
    });

    document.getElementById('total').textContent = rupiah(total);
}

document.getElementById('formTransaksi').addEventListener('submit', function(e) {

    let items = document.querySelectorAll('.item');

    if (items.length === 0) {
        e.preventDefault();
        alert('Tambahkan minimal satu menu!');
        return;
    }

    let valid = true;

    items.forEach(item => {
        let select = item.querySelector('select');
        let jumlah = Number(item.querySelector('input').value);
        let stok = Number(select.selectedOptions[0]?.dataset.stok) || 0;

        if (!select.value || jumlah < 1 || jumlah > stok) {
            valid = false;
        }
    });

    if (!valid) {
        e.preventDefault();
        alert('Periksa kembali menu dan jumlah pesanan. Jumlah tidak boleh melebihi stok!');
    }
});

tambahItem();
</script>

</body>
</html>
