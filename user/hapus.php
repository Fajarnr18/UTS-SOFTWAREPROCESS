<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

$toast = "";
$toastType = "";

$id = $_GET['id'] ?? 0;

if($id == 0){
    die("ID tidak valid!");
}

// cegah hapus diri sendiri
if($id == $_SESSION['id_user']){
    $toast = "Tidak bisa menghapus akun yang sedang login!";
    $toastType = "error";
}else{

    // cek transaksi
    $cek = $pdo->prepare("
        SELECT * FROM t_penjualan
        WHERE id_user=?
    ");

    $cek->execute([$id]);

    if($cek->rowCount() > 0){

        $toast = "User tidak bisa dihapus karena memiliki riwayat transaksi!";
        $toastType = "error";

    }else{

        // hapus user
        $hapus = $pdo->prepare("
            DELETE FROM m_user
            WHERE id_user=?
        ");

        $hapus->execute([$id]);

        $toast = "User berhasil dihapus!";
        $toastType = "success";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete User</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Segoe UI, sans-serif;
}

body{
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background:linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    overflow:hidden;
}

/* FLOAT BG */
.bg{
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
    filter:blur(60px);
    animation: float 6s infinite ease-in-out;
}

.bg.one{top:10%;left:10%;}
.bg.two{bottom:10%;right:10%;animation-delay:2s;}

@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-40px);}
}

/* CARD */
.card{
    width:420px;
    padding:30px;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(18px);
    border:1px solid rgba(255,255,255,0.25);
    border-radius:18px;
    text-align:center;
    color:white;
    box-shadow:0 20px 40px rgba(0,0,0,0.35);

    animation: pop 0.5s ease;
    position:relative;
    z-index:10;
}

@keyframes pop{
    from{transform:scale(0.8);opacity:0;}
    to{transform:scale(1);opacity:1;}
}

/* ICON */
.icon{
    font-size:60px;
    margin-bottom:10px;
}

/* TOAST */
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

/* BUTTON */
.btn{
    display:inline-block;
    margin-top:18px;
    padding:12px 18px;
    border-radius:10px;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
    color:white;
}

.btn-back{
    background:rgba(255,255,255,0.2);
}

.btn-back:hover{
    transform:scale(1.05);
    background:rgba(255,255,255,0.3);
}

</style>
</head>

<body>

<div class="bg one"></div>
<div class="bg two"></div>

<!-- TOAST -->
<?php if($toast != ""): ?>
<div class="toast <?= $toastType ?> show" id="toast">
    <?= $toast ?>
</div>
<?php endif; ?>

<div class="card">

    <div class="icon">🧑‍💼</div>

    <h2>Hapus User</h2>

    <p style="margin-top:10px;font-size:14px;opacity:0.9;">
        Proses penghapusan user telah diproses.
    </p>

    <a href="index.php" class="btn btn-back">
        ← Kembali ke List User
    </a>

</div>

<script>

// auto hide + redirect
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