<?php
session_start();
require '../koneksi.php';

if (!isset($_GET['nota'])) {
    die("Nota tidak ditemukan!");
}

$nomor_nota = $_GET['nota'];

$query = $pdo->prepare("
    SELECT t_penjualan.*, m_user.username
    FROM t_penjualan
    JOIN m_user ON t_penjualan.id_user = m_user.id_user
    WHERE nomor_nota = ?
");

$query->execute([$nomor_nota]);
$penjualan = $query->fetch();

if (!$penjualan) {
    die("Data penjualan tidak ditemukan!");
}

$detail = $pdo->prepare("
    SELECT t_penjualan_detail.*, m_produk.nama_produk
    FROM t_penjualan_detail
    JOIN m_produk ON t_penjualan_detail.id_produk = m_produk.id_produk
    WHERE id_penjualan = ?
");

$detail->execute([$penjualan['id_penjualan']]);
$items = $detail->fetchAll();

$uang_bayar = (float) ($penjualan['uang_bayar'] ?? 0);
$total_bayar = (float) ($penjualan['total_bayar'] ?? 0);

$kembalian = $uang_bayar - $total_bayar;
if ($kembalian < 0) $kembalian = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Nota Transaksi</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
    color:white;
}

.wrapper{
    width:380px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(16px);
    border:1px solid rgba(255,255,255,0.25);

    border-radius:18px;
    padding:20px;

    box-shadow:0 20px 40px rgba(0,0,0,0.3);

    animation: pop 0.6s ease;
}

@keyframes pop{
    from{transform:scale(0.8);opacity:0;}
    to{transform:scale(1);opacity:1;}
}

.header{
    text-align:center;
    margin-bottom:10px;
}

.header h2{
    font-size:20px;
}

.header small{
    opacity:0.8;
}

hr{
    border:none;
    border-top:1px dashed rgba(255,255,255,0.4);
    margin:10px 0;
}

.info{
    font-size:13px;
    line-height:1.6;
}

.item{
    font-size:13px;
    margin-bottom:8px;
}

.row{
    display:flex;
    justify-content:space-between;
    font-size:12px;
    opacity:0.9;
}

.total{
    margin-top:10px;
    padding-top:10px;
}

.total .row{
    font-size:14px;
    font-weight:bold;
}

.btn{
    width:100%;
    margin-top:12px;
    padding:12px;

    border:none;
    border-radius:10px;

    background: linear-gradient(90deg, #00c6ff, #0072ff);
    color:white;

    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

.btn-back{
    background: linear-gradient(90deg, #34d399, #059669);
}

.footer{
    text-align:center;
    margin-top:10px;
    font-size:12px;
    opacity:0.85;
}

@media print{
    body{
        background:white;
        color:black;
    }

    .wrapper{
        background:white;
        color:black;
        box-shadow:none;
        border:none;
        width:58mm;
    }

    .btn{
        display:none;
    }
}
</style>

</head>

<body>

<div class="wrapper">

    <div class="header">
        <h2>🧾 SI-KASIR STORE</h2>
        <small>Jl. MajuJaya No.1</small>
    </div>

    <hr>

    <div class="info">
        Kasir : <?= htmlspecialchars($penjualan['username']); ?><br>
        Nota : <?= htmlspecialchars($penjualan['nomor_nota']); ?><br>
        <?= date('d-m-Y H:i', strtotime($penjualan['tgl_transaksi'])); ?>
    </div>

    <hr>

    <?php foreach ($items as $item): 
        $qty = (float)$item['qty'];
        $subtotal = (float)$item['subtotal'];
        $harga = $qty > 0 ? $subtotal / $qty : 0;
    ?>
        <div class="item">
            <div><?= htmlspecialchars($item['nama_produk']); ?></div>
            <div class="row">
                <span><?= $qty; ?> x <?= number_format($harga,0,',','.'); ?></span>
                <span><?= number_format($subtotal,0,',','.'); ?></span>
            </div>
        </div>
    <?php endforeach; ?>

    <hr>

    <div class="total">
        <div class="row">
            <span>TOTAL</span>
            <span>Rp <?= number_format($total_bayar,0,',','.'); ?></span>
        </div>

        <div class="row">
            <span>BAYAR</span>
            <span>Rp <?= number_format($uang_bayar,0,',','.'); ?></span>
        </div>

        <div class="row">
            <span>KEMBALIAN</span>
            <span>Rp <?= number_format($kembalian,0,',','.'); ?></span>
        </div>
    </div>

    <hr>

    <div class="footer">
        ⭐ TERIMA KASIH ⭐<br>
        Barang yang sudah dibeli tidak dapat dikembalikan
    </div>

    <button class="btn" onclick="window.print()">
        🖨 PRINT STRUK
    </button>

    <button class="btn btn-back" onclick="goBack()">
        ⬅ KEMBALI KE DASHBOARD
    </button>

</div>

<script>
// auto redirect setelah print
window.onafterprint = function(){
    window.location.href = "../dashboard.php";
};

function goBack(){
    window.location.href = "../dashboard.php";
}
</script>

</body>
</html>