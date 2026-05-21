<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require '../koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if(!isset($_SESSION['username'])){
    header("Location: ../index.php");
    exit;
}

if(empty($_SESSION['cart'])){
    echo "
    <script>
    alert('Cart masih kosong!');
    window.location='index.php';
    </script>
    ";
    exit;
}

$total_bayar = 0;

foreach($_SESSION['cart'] as $cart){
    $subtotal = $cart['harga'] * $cart['qty'];
    $total_bayar += $subtotal;
}

$uang_bayar = $_POST['bayar'] ?? $_POST['uang_bayar'] ?? 0;

if($uang_bayar < $total_bayar){
    echo "
    <script>
    alert('Uang bayar kurang!');
    window.location='index.php';
    </script>
    ";
    exit;
}

$kembalian = $uang_bayar - $total_bayar;

$nomor_nota = "PJN-" . date("YmdHis");

$tanggal = date('Y-m-d H:i:s');

$pdo->beginTransaction();

try{

    $query = $pdo->prepare("
        INSERT INTO t_penjualan
        (nomor_nota, tgl_transaksi, total_bayar, uang_bayar, id_user)
        VALUES (?, ?, ?, ?, ?)
    ");

    $query->execute([
        $nomor_nota,
        $tanggal,
        $total_bayar,
        $uang_bayar,
        $_SESSION['id_user']
    ]);

    $id_penjualan = $pdo->lastInsertId();

    foreach($_SESSION['cart'] as $cart){

        $id_produk = $cart['id_produk'];
        $qty = $cart['qty'];
        $harga = $cart['harga'];

        $subtotal = $harga * $qty;

        $cek = $pdo->prepare("SELECT * FROM m_produk WHERE id_produk=?");
        $cek->execute([$id_produk]);

        $produk = $cek->fetch();

        if($produk['stok'] < $qty){
            throw new Exception("Stok ".$produk['nama_produk']." tidak cukup!");
        }

        $detail = $pdo->prepare("
            INSERT INTO t_penjualan_detail
            (id_penjualan, id_produk, qty, subtotal)
            VALUES (?, ?, ?, ?)
        ");

        $detail->execute([
            $id_penjualan,
            $id_produk,
            $qty,
            $subtotal
        ]);

        $update = $pdo->prepare("
            UPDATE m_produk
            SET stok = stok - ?
            WHERE id_produk=?
        ");

        $update->execute([$qty, $id_produk]);

        $log = $pdo->prepare("
            INSERT INTO t_log_stok
            (id_produk, jumlah, tipe, keterangan)
            VALUES (?, ?, 'Keluar', ?)
        ");

        $keterangan = "Penjualan Nota ".$nomor_nota;

        $log->execute([$id_produk, $qty, $keterangan]);
    }

    $pdo->commit();

    unset($_SESSION['cart']);

}catch(Exception $e){

    $pdo->rollBack();

    echo "
    <script>
    alert('".$e->getMessage()."');
    window.location='index.php';
    </script>
    ";

    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Checkout Berhasil</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;

    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color:white;
    overflow:hidden;
}

/* ANIMATION BACKGROUND */
.bg-circle{
    position:absolute;
    width:300px;
    height:300px;
    border-radius:50%;
    background: rgba(255,255,255,0.1);
    animation: float 6s infinite ease-in-out;
}

.bg-circle:nth-child(1){
    top:10%;
    left:10%;
}

.bg-circle:nth-child(2){
    bottom:10%;
    right:10%;
    animation-delay:2s;
}

@keyframes float{
    0%,100%{ transform:translateY(0); }
    50%{ transform:translateY(-30px); }
}

/* CARD */
.card{
    width:420px;
    padding:30px;
    border-radius:18px;

    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(16px);
    border:1px solid rgba(255,255,255,0.25);

    box-shadow:0 20px 40px rgba(0,0,0,0.3);

    text-align:center;
    animation: pop 0.6s ease;
    z-index:10;
}

@keyframes pop{
    from{
        opacity:0;
        transform:scale(0.8);
    }
    to{
        opacity:1;
        transform:scale(1);
    }
}

/* CHECK ICON */
.check{
    font-size:60px;
    margin-bottom:10px;
    animation: bounce 1s ease;
}

@keyframes bounce{
    0%{ transform:scale(0); }
    50%{ transform:scale(1.2); }
    100%{ transform:scale(1); }
}

h2{
    margin-bottom:15px;
    font-size:22px;
}

.info{
    margin-top:10px;
    font-size:14px;
    line-height:1.6;
    color:rgba(255,255,255,0.9);
}

.box{
    margin-top:15px;
    padding:12px;
    border-radius:10px;

    background: rgba(255,255,255,0.15);
    text-align:left;
    font-size:14px;
}

.btn{
    display:inline-block;
    margin-top:20px;
    padding:12px 18px;

    border-radius:10px;
    text-decoration:none;
    color:white;

    background: linear-gradient(90deg, #00c6ff, #0072ff);

    transition:0.3s;
    font-weight:bold;
}

.btn:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

.small{
    margin-top:10px;
    font-size:12px;
    opacity:0.8;
}
</style>

</head>

<body>

<div class="bg-circle"></div>
<div class="bg-circle"></div>

<div class="card">

    <div class="check">✔</div>

    <h2>Transaksi Berhasil</h2>

    <div class="info">
        Pembayaran kamu sudah berhasil diproses
    </div>

    <div class="box">
        <b>No Nota:</b> <?= $nomor_nota; ?><br>
        <b>Total:</b> Rp <?= number_format($total_bayar); ?><br>
        <b>Bayar:</b> Rp <?= number_format($uang_bayar); ?><br>
        <b>Kembalian:</b> Rp <?= number_format($kembalian); ?><br>
    </div>

    <div class="small">
        Struk akan diarahkan otomatis...
    </div>

    <a class="btn" href="nota.php?nota=<?= $nomor_nota; ?>">
        Lihat Struk
    </a>

</div>

</body>
</html>