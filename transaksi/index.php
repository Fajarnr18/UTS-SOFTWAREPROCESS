<?php
session_start();
require '../koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: ../index.php");
    exit;
}

if($_SESSION['role'] !== 'Kasir'){
    header("Location: ../dashboard.php");
    exit;
}

if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$produk = $pdo->query("
    SELECT * FROM m_produk
    ORDER BY nama_produk ASC
")->fetchAll();

$total = 0;

foreach($_SESSION['cart'] as $item){
    $total += $item['subtotal'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Transaksi Kasir</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    padding:20px;

    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color:white;
}

.kembali{
    display:inline-block;
    margin-bottom:15px;

    text-decoration:none;
    color:white;

    background: rgba(255,255,255,0.15);
    padding:10px 14px;
    border-radius:10px;

    backdrop-filter: blur(10px);
    border:1px solid rgba(255,255,255,0.2);
}

.kembali:hover{
    background: rgba(255,255,255,0.25);
}

h1{
    margin-bottom:20px;
    letter-spacing:1px;
}

.container{
    display:grid;
    grid-template-columns: 1fr 1.3fr;
    gap:20px;
}

/* CARD */
.card{
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(14px);
    border:1px solid rgba(255,255,255,0.2);

    border-radius:16px;
    padding:20px;

    box-shadow:0 10px 25px rgba(0,0,0,0.25);
}

/* FORM */
select, input{
    width:100%;
    padding:12px;
    margin-top:12px;

    border:none;
    border-radius:10px;
    outline:none;

    background: rgba(255,255,255,0.9);
    transition:0.2s;
}

select:focus, input:focus{
    transform: scale(1.02);
    box-shadow:0 0 10px rgba(0,170,255,0.6);
}

button{
    width:100%;
    padding:12px;
    margin-top:15px;

    border:none;
    border-radius:10px;

    background: linear-gradient(90deg, #00c6ff, #0072ff);
    color:white;

    font-weight:bold;
    cursor:pointer;

    transition:0.3s;
}

button:hover{
    transform: translateY(-2px);
    box-shadow:0 10px 20px rgba(0,114,255,0.4);
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    margin-top:10px;
    overflow:hidden;
    border-radius:10px;
}

th, td{
    padding:10px;
    text-align:center;
    font-size:14px;
}

th{
    background: rgba(0,0,0,0.4);
}

td{
    background: rgba(255,255,255,0.08);
}

tr:hover td{
    background: rgba(255,255,255,0.15);
}

/* DELETE */
.hapus{
    display:inline-block;
    padding:6px 10px;

    background:#ff4d4d;
    color:white;
    border-radius:6px;
    text-decoration:none;
    font-size:12px;
}

/* TOTAL */
.total{
    margin-top:15px;
    font-size:18px;
    font-weight:bold;
}

/* EMPTY */
.empty{
    padding:20px;
    color:#ddd;
}

/* RESPONSIVE */
@media(max-width:900px){
    .container{
        grid-template-columns:1fr;
    }
}
</style>

</head>

<body>

<a href="../dashboard.php" class="kembali">
← Kembali Dashboard
</a>

<h1>💳 TRANSAKSI KASIR</h1>

<div class="container">

<!-- KIRI -->
<div class="card">

<h3>➕ Tambah Barang</h3>

<form action="tambah_cart.php" method="POST">

<select name="id_produk" required>
<option value="">-- Pilih Produk --</option>

<?php foreach($produk as $p): ?>
<option value="<?= $p['id_produk']; ?>">
<?= $p['nama_produk']; ?> (Stok: <?= $p['stok']; ?>)
</option>
<?php endforeach; ?>

</select>

<input
    type="number"
    name="qty"
    placeholder="Jumlah Qty"
    required
    min="1"
/>

<button type="submit" name="tambah">
Tambah ke Cart
</button>

</form>

</div>

<!-- KANAN -->
<div class="card">

<h3>🛒 Keranjang Belanja</h3>

<table>

<tr>
<th>Produk</th>
<th>Harga</th>
<th>Qty</th>
<th>Subtotal</th>
<th>Aksi</th>
</tr>

<?php if(count($_SESSION['cart']) > 0){ ?>

<?php foreach($_SESSION['cart'] as $index => $item): ?>

<tr>
<td><?= $item['nama_produk']; ?></td>
<td>Rp <?= number_format($item['harga']); ?></td>
<td><?= $item['qty']; ?></td>
<td>Rp <?= number_format($item['subtotal']); ?></td>
<td>
<a href="hapus_cart.php?index=<?= $index; ?>"
   class="hapus"
   onclick="return confirm('Hapus item ini?')">
X
</a>
</td>
</tr>

<?php endforeach; ?>

<?php } else { ?>

<tr>
<td colspan="5" class="empty">
Keranjang masih kosong 😴
</td>
</tr>

<?php } ?>

</table>

<div class="total">
Total: Rp <?= number_format($total); ?>
</div>

<br>

<form action="checkout.php" method="POST">

<input
    type="number"
    name="bayar"
    placeholder="Uang Bayar"
    required
    min="<?= $total; ?>"
/>

<button type="submit">
💰 Selesaikan Transaksi
</button>

</form>

</div>

</div>

</body>
</html>