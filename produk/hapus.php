<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

$id = $_GET['id'] ?? 0;

if($id == 0){
    die("ID tidak valid!");
}

/* =========================
   CEK TRANSAKSI
========================= */
$cek = $pdo->prepare("
    SELECT COUNT(*) 
    FROM t_penjualan_detail 
    WHERE id_produk=?
");
$cek->execute([$id]);

if($cek->fetchColumn() > 0){
    die("
    <div style='
        font-family:Arial;
        text-align:center;
        padding:50px;
        background:linear-gradient(135deg,#0f172a,#1e3a8a);
        color:white;
        min-height:100vh;
    '>
        <h2>⚠ Produk Tidak Bisa Dihapus</h2>
        <p>Sudah digunakan dalam transaksi.</p>

        <a href='index.php' style='
            display:inline-block;
            margin-top:20px;
            padding:12px 22px;
            background:#ef4444;
            color:white;
            text-decoration:none;
            border-radius:10px;
            font-weight:bold;
        '>Kembali</a>
    </div>
    ");
}

/* =========================
   PROSES DELETE
========================= */
if(isset($_POST['hapus'])){

    $pdo->prepare("DELETE FROM t_log_stok WHERE id_produk=?")
        ->execute([$id]);

    $pdo->prepare("DELETE FROM m_produk WHERE id_produk=?")
        ->execute([$id]);

    header("Location:index.php?hapus=success");
    exit;
}

?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hapus Produk</title>

<style>

/* =========================
   BASE
========================= */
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
    filter:blur(60px);
    border-radius:50%;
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
    font-size:55px;
    margin-bottom:10px;
    animation: shake 1.5s infinite;
}

@keyframes shake{
    0%,100%{transform:rotate(0);}
    25%{transform:rotate(-6deg);}
    50%{transform:rotate(6deg);}
    75%{transform:rotate(-6deg);}
}

/* TEXT */
h2{
    margin-bottom:10px;
}

p{
    font-size:14px;
    opacity:0.9;
}

/* BUTTON */
button, a{
    display:inline-block;
    margin-top:18px;
    padding:12px 18px;
    border:none;
    border-radius:10px;
    font-weight:bold;
    cursor:pointer;
    text-decoration:none;
    transition:0.3s;
}

/* DELETE */
.btn-delete{
    background:linear-gradient(90deg,#ef4444,#dc2626);
    color:white;
}

.btn-delete:hover{
    transform:scale(1.05);
}

/* CANCEL */
.btn-cancel{
    background:rgba(255,255,255,0.2);
    color:white;
    margin-left:10px;
}

.btn-cancel:hover{
    background:rgba(255,255,255,0.3);
}

/* CONFIRM OVERLAY */
.overlay{
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.5);
    display:none;
    justify-content:center;
    align-items:center;
    z-index:99;
}

.overlay.active{
    display:flex;
}

.modal{
    background:white;
    padding:25px;
    border-radius:15px;
    text-align:center;
    width:320px;
    animation: pop 0.3s ease;
}

.modal h3{
    margin-bottom:10px;
}

.modal button{
    margin-top:15px;
    width:100%;
}

/* TOAST SUCCESS */
.toast{
    position:fixed;
    top:20px;
    right:-400px;
    background:linear-gradient(90deg,#10b981,#059669);
    color:white;
    padding:12px 18px;
    border-radius:10px;
    font-weight:bold;
    transition:0.5s;
}

.toast.show{
    right:20px;
}

</style>

</head>

<body>

<div class="bg one"></div>
<div class="bg two"></div>

<!-- TOAST SUCCESS -->
<?php if(isset($_GET['hapus']) && $_GET['hapus']=='success'): ?>
<div class="toast show" id="toast">
    Produk berhasil dihapus!
</div>
<?php endif; ?>

<div class="card">

    <div class="icon">🗑️</div>

    <h2>Hapus Produk?</h2>

    <p>
        Produk akan dihapus permanen.<br>
        Tindakan ini tidak bisa dibatalkan.
    </p>

    <button class="btn-delete" onclick="openModal()">
        Ya, Hapus
    </button>

    <a href="index.php" class="btn-cancel">
        Batal
    </a>

</div>

<!-- CONFIRM MODAL -->
<div class="overlay" id="overlay">

    <div class="modal">

        <h3>Yakin hapus produk ini?</h3>
        <p style="font-size:13px;color:#555;">
            Data tidak bisa dikembalikan.
        </p>

        <form method="POST">

            <button type="submit" name="hapus" class="btn-delete">
                Ya, Hapus Permanen
            </button>

        </form>

        <button onclick="closeModal()" class="btn-cancel">
            Batal
        </button>

    </div>

</div>

<script>

/* MODAL */
function openModal(){
    document.getElementById("overlay").classList.add("active");
}

function closeModal(){
    document.getElementById("overlay").classList.remove("active");
}

/* TOAST AUTO CLOSE */
const toast = document.getElementById("toast");

if(toast){
    setTimeout(()=>{
        toast.classList.remove("show");
    },3000);
}

</script>

</body>
</html>