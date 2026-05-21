<?php
session_start();
require '../koneksi.php';

if(!isset($_SESSION['username'])){
    header("Location: ../index.php");
    exit;
}

if($_SESSION['role'] !== 'Admin'){
    header("Location: ../dashboard.php");
    exit;
}

// =======================
// SEARCH
// =======================
$cari = "";

if(isset($_GET['cari'])){

    $cari = trim($_GET['cari']);

    $query = $pdo->prepare("
        SELECT * FROM m_produk
        WHERE nama_produk LIKE ?
        ORDER BY id_produk DESC
    ");

    $query->execute(["%$cari%"]);

} else {

    $query = $pdo->query("
        SELECT * FROM m_produk
        ORDER BY id_produk DESC
    ");
}

$produk = $query->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kelola Produk</title>

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>

<style>

/* RESET */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

/* BACKGROUND */
body{
    background: linear-gradient(135deg,#0f172a,#1e40af,#2563eb);
    min-height:100vh;
    padding:30px;
    animation: bgMove 8s infinite alternate;
}

@keyframes bgMove{
    from{background-position:left;}
    to{background-position:right;}
}

/* CONTAINER */
.container{
    width:95%;
    margin:auto;
    animation: fadeIn 0.8s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* HEADER */
.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;

    margin-bottom:30px;

    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);

    padding:25px;
    border-radius:20px;

    border:1px solid rgba(255,255,255,0.15);

    box-shadow:0 10px 30px rgba(0,0,0,0.2);

    animation: pop 0.6s ease;
}

@keyframes pop{
    from{transform:scale(0.95); opacity:0;}
    to{transform:scale(1); opacity:1;}
}

.header h1{
    color:white;
    font-size:32px;
}

.header h1 i{
    margin-right:10px;
    color:#93c5fd;
}

/* BUTTON */
.btn{
    text-decoration:none;
    padding:12px 18px;
    border-radius:12px;
    color:white;
    font-weight:bold;
    transition:0.3s;
    display:inline-block;
    border:none;
}

.btn:hover{
    transform:translateY(-3px) scale(1.03);
}

/* BUTTON STYLE */
.tambah{
    background:linear-gradient(90deg,#10b981,#059669);
}

.kembali{
    background:linear-gradient(90deg,#374151,#1f2937);
    margin-right:10px;
}

.edit{
    background:linear-gradient(90deg,#f59e0b,#d97706);
}

.hapus{
    background:linear-gradient(90deg,#ef4444,#dc2626);
}

/* CARD */
.card{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.15);
    border-radius:25px;
    padding:25px;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    animation: fadeIn 1s ease;
}

/* SEARCH */
.search-box{
    margin-bottom:20px;
}

.search-box input{
    width:100%;
    padding:14px;
    border-radius:12px;
    border:none;
    outline:none;

    background:rgba(255,255,255,0.15);
    color:white;

    transition:0.3s;
}

.search-box input:focus{
    transform:scale(1.02);
    background:rgba(255,255,255,0.25);
}

.search-box input::placeholder{
    color:#d1d5db;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    overflow:hidden;
    border-radius:12px;
}

table th{
    background:#111827;
    color:white;
    padding:15px;
}

table td{
    background:rgba(255,255,255,0.08);
    color:white;
    padding:15px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.1);
    transition:0.3s;
}

table tr:hover td{
    background:rgba(255,255,255,0.18);
    transform:scale(1.01);
}

/* STOK */
.stok{
    background:#2563eb;
    padding:6px 12px;
    border-radius:20px;
}

/* BADGE */
.badge{
    background:#ef4444;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}

.aman{
    background:#10b981;
    padding:6px 12px;
    border-radius:20px;
    font-size:12px;
}

/* AKSI */
.aksi{
    display:flex;
    justify-content:center;
    gap:10px;
    flex-wrap:wrap;
}

/* EMPTY */
.empty{
    text-align:center;
    padding:20px;
    color:white;
}

/* RESPONSIVE */
@media(max-width:768px){
    .header{
        flex-direction:column;
        gap:15px;
        text-align:center;
    }

    table{
        font-size:13px;
    }
}

</style>

</head>

<body>

<div class="container">

<!-- HEADER -->
<div class="header">

<h1>
<i class="fa-solid fa-box"></i>
Kelola Produk
</h1>

<div>

<a href="../dashboard.php" class="btn kembali">
<i class="fa-solid fa-house"></i> Dashboard
</a>

<a href="tambah.php" class="btn tambah">
<i class="fa-solid fa-plus"></i> Tambah Produk
</a>

</div>

</div>

<!-- CARD -->
<div class="card">

<!-- SEARCH -->
<div class="search-box">

<form method="GET">
<input
type="text"
name="cari"
placeholder="Cari nama produk..."
value="<?= $cari; ?>"
>
</form>

</div>

<!-- TABLE -->
<table>

<tr>
<th>No</th>
<th>Nama Produk</th>
<th>Harga</th>
<th>Stok</th>
<th>Status</th>
<th>Aksi</th>
</tr>

<?php if(count($produk) > 0): ?>

<?php $no=1; foreach($produk as $p): ?>

<tr>

<td><?= $no++; ?></td>
<td><?= $p['nama_produk']; ?></td>
<td>Rp <?= number_format($p['harga_jual']); ?></td>

<td>
<span class="stok"><?= $p['stok']; ?> pcs</span>
</td>

<td>
<?php if($p['stok'] < 5): ?>
<span class="badge">Stok Kritis</span>
<?php else: ?>
<span class="aman">Aman</span>
<?php endif; ?>
</td>

<td>
<div class="aksi">

<a href="edit.php?id=<?= $p['id_produk']; ?>" class="btn edit">
<i class="fa-solid fa-pen-to-square"></i>
Edit
</a>

<a href="hapus.php?id=<?= $p['id_produk']; ?>"
class="btn hapus"
onclick="return confirm('Yakin hapus produk ini?')">
<i class="fa-solid fa-trash"></i>
Hapus
</a>

</div>
</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>
<td colspan="6" class="empty">
Belum ada produk
</td>
</tr>

<?php endif; ?>

</table>

</div>

</div>

</body>
</html>