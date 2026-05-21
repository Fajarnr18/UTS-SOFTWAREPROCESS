<?php
session_start();
require '../koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if(!isset($_SESSION['username'])){
    header("Location: ../index.php");
    exit;
}

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

/* =========================
   DELETE TRANSAKSI
========================= */
$toast = "";
$toastType = "";

if(isset($_GET['hapus'])){

    $id = $_GET['hapus'];

    $pdo->beginTransaction();

    try{

        $detail = $pdo->prepare("
            SELECT *
            FROM t_penjualan_detail
            WHERE id_penjualan=?
        ");
        $detail->execute([$id]);
        $details = $detail->fetchAll();

        foreach($details as $d){

            $update = $pdo->prepare("
                UPDATE m_produk
                SET stok = stok + ?
                WHERE id_produk=?
            ");

            $update->execute([
                $d['qty'],
                $d['id_produk']
            ]);
        }

        $pdo->prepare("
            DELETE FROM t_penjualan_detail
            WHERE id_penjualan=?
        ")->execute([$id]);

        $pdo->prepare("
            DELETE FROM t_penjualan
            WHERE id_penjualan=?
        ")->execute([$id]);

        $pdo->commit();

        $toast = "Transaksi berhasil dihapus!";
        $toastType = "success";

    }catch(Exception $e){

        $pdo->rollBack();

        $toast = "Gagal hapus transaksi!";
        $toastType = "error";
    }
}

/* =========================
   DATA PENJUALAN
========================= */
$query = $pdo->query("
    SELECT t_penjualan.*, m_user.username
    FROM t_penjualan
    INNER JOIN m_user ON t_penjualan.id_user = m_user.id_user
    ORDER BY t_penjualan.tgl_transaksi DESC
");

$penjualan = $query->fetchAll();

/* =========================
   BEST SELLER
========================= */
$bestseller = $pdo->query("
    SELECT m_produk.nama_produk,
    SUM(t_penjualan_detail.qty) as total_terjual
    FROM t_penjualan_detail
    INNER JOIN m_produk ON t_penjualan_detail.id_produk = m_produk.id_produk
    GROUP BY t_penjualan_detail.id_produk
    ORDER BY total_terjual DESC
    LIMIT 5
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Laporan Penjualan</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial;
}

body{
    background:linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    min-height:100vh;
    padding:30px;
}

.container{
    width:95%;
    margin:auto;
}

/* =======================
   TOAST
======================= */
.toast{
    position:fixed;
    top:20px;
    right:-400px;
    padding:15px 18px;
    border-radius:10px;
    color:white;
    font-weight:bold;
    transition:0.5s;
    z-index:9999;
}

.toast.show{right:20px;}

.toast.success{
    background:linear-gradient(90deg,#10b981,#059669);
}

.toast.error{
    background:linear-gradient(90deg,#ef4444,#dc2626);
}

/* =======================
   BACK BUTTON (NEW MODERN DASHBOARD BUTTON)
======================= */
.back-dashboard{
    display:inline-flex;
    align-items:center;
    gap:10px;

    margin-bottom:18px;
    padding:12px 18px;

    color:white;
    text-decoration:none;
    font-weight:bold;

    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(12px);

    border:1px solid rgba(255,255,255,0.2);
    border-radius:12px;

    transition:0.3s;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
}

.back-dashboard:hover{
    transform:translateY(-3px) scale(1.03);
    background:rgba(255,255,255,0.18);
}

.back-dashboard i{
    color:#93c5fd;
}

/* =======================
   TOPBAR
======================= */
.topbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    margin-bottom:25px;
    background:rgba(255,255,255,0.1);
    backdrop-filter:blur(10px);
    padding:25px;
    border-radius:20px;
    border:1px solid rgba(255,255,255,0.1);
}

.topbar h1{
    color:white;
    font-size:34px;
}

.jam{
    color:white;
}

/* =======================
   CARD & TABLE
======================= */
.card{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(12px);
    border-radius:25px;
    padding:25px;
    margin-bottom:30px;
}

table{
    width:100%;
    border-collapse:collapse;
}

th{
    background:#111827;
    color:white;
    padding:15px;
}

td{
    background:rgba(255,255,255,0.08);
    color:white;
    padding:14px;
    text-align:center;
}

tr:hover td{
    background:rgba(255,255,255,0.15);
}

.hapus{
    background:#ef4444;
    color:white;
    padding:10px 14px;
    border-radius:8px;
    text-decoration:none;
    display:inline-block;
}

.hapus:hover{
    background:#dc2626;
}

.total{color:#4ade80;font-weight:bold;}
.best{color:#93c5fd;font-weight:bold;}
.kosong{color:#fca5a5;font-weight:bold;}

</style>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>

<body>

<!-- TOAST -->
<?php if($toast != ""): ?>
<div class="toast <?= $toastType ?> show" id="toast">
    <?= $toast ?>
</div>
<?php endif; ?>

<div class="container">

<!-- ✅ MODERN BACK BUTTON -->
<a href="../dashboard.php" class="back-dashboard">
    <i class="fa-solid fa-house"></i>
    Kembali ke Dashboard
</a>

<div class="topbar">
    <h1>📊 Laporan Penjualan</h1>
    <div class="jam"><?= date('d-m-Y H:i:s'); ?> WIB</div>
</div>

<div class="card">
<h2 style="color:white;">🔥 Best Seller</h2>

<table>
<tr>
<th>Rank</th>
<th>Produk</th>
<th>Total</th>
</tr>

<?php $rank=1; foreach($bestseller as $b): ?>
<tr>
<td>#<?= $rank++ ?></td>
<td class="best"><?= $b['nama_produk'] ?></td>
<td><?= $b['total_terjual'] ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>

<div class="card">
<h2 style="color:white;">📦 Data Penjualan</h2>

<table>
<tr>
<th>No</th>
<th>Nota</th>
<th>Tanggal</th>
<th>Kasir</th>
<th>Total</th>
<th>Aksi</th>
</tr>

<?php $no=1; foreach($penjualan as $p): ?>
<tr>
<td><?= $no++ ?></td>
<td><?= $p['nomor_nota'] ?></td>
<td><?= date('d-m-Y H:i:s', strtotime($p['tgl_transaksi'])) ?></td>
<td><?= $p['username'] ?></td>
<td class="total">Rp <?= number_format($p['total_bayar']) ?></td>
<td>
<a href="?hapus=<?= $p['id_penjualan'] ?>" class="hapus"
onclick="return confirm('Hapus transaksi ini?')">
Hapus
</a>
</td>
</tr>
<?php endforeach; ?>

</table>
</div>

</div>

<script>
const toast = document.getElementById("toast");

if(toast){
    setTimeout(()=>{
        toast.classList.remove("show");
        setTimeout(()=>{
            window.location.href = "index.php";
        },500);
    },2000);
}
</script>

</body>
</html>