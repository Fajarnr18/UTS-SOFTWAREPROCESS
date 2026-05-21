<?php
session_start();

if(!isset($_SESSION['username'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard SI-KASIR</title>

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
rel="stylesheet"
/>

<style>

/* =======================
   BASE
======================= */
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background: linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    min-height:100vh;
    overflow-x:hidden;
    cursor:none;

    animation: pageFade 0.8s ease;
}

/* =======================
   CUSTOM CURSOR
======================= */
.cursor{
    position:fixed;
    width:18px;
    height:18px;
    border-radius:50%;
    background:#fff;
    pointer-events:none;
    transform:translate(-50%, -50%);
    z-index:9999;
    transition:
        transform 0.1s ease,
        width 0.3s ease,
        height 0.3s ease,
        background 0.3s ease,
        box-shadow 0.3s ease;
        
    box-shadow:
        0 0 10px #60a5fa,
        0 0 20px #60a5fa,
        0 0 40px #60a5fa;
}

.cursor-follower{
    position:fixed;
    width:40px;
    height:40px;
    border:2px solid rgba(255,255,255,0.6);
    border-radius:50%;
    pointer-events:none;
    transform:translate(-50%, -50%);
    z-index:9998;
    transition:0.15s linear;
}

/* Hover Effect */
.cursor.hover{
    width:30px;
    height:30px;
    background:#60a5fa;
    box-shadow:
        0 0 15px #60a5fa,
        0 0 30px #60a5fa,
        0 0 60px #60a5fa;
}

/* Click Effect */
.cursor.click{
    transform:translate(-50%, -50%) scale(0.7);
}

/* =======================
   PAGE FADE IN
======================= */
@keyframes pageFade{
    from{
        opacity:0;
        transform: scale(1.02);
    }
    to{
        opacity:1;
        transform: scale(1);
    }
}

/* =======================
   FLOAT BG EFFECT
======================= */
.bg{
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.08);
    filter:blur(60px);
    border-radius:50%;
    animation: float 6s infinite ease-in-out;
    z-index:0;
}

.bg.one{
    top:10%;
    left:10%;
}

.bg.two{
    bottom:10%;
    right:10%;
    animation-delay:2s;
}

@keyframes float{
    0%,100%{
        transform:translateY(0);
    }
    50%{
        transform:translateY(-40px);
    }
}

/* =======================
   NAVBAR
======================= */
.navbar{
    width:100%;
    padding:20px 50px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    border-bottom:1px solid rgba(255,255,255,0.1);

    animation: slideDown 0.8s ease;
}

@keyframes slideDown{
    from{
        transform:translateY(-60px);
        opacity:0;
    }
    to{
        transform:translateY(0);
        opacity:1;
    }
}

.logo{
    color:white;
    font-size:28px;
    font-weight:bold;
    letter-spacing:1px;
}

.logo i{
    color:#60a5fa;
    margin-right:10px;
}

.logout{
    text-decoration:none;
    color:white;
    background:#ef4444;
    padding:12px 20px;
    border-radius:10px;
    transition:0.3s;
    font-weight:bold;
}

.logout:hover{
    background:#dc2626;
    transform:scale(1.05);
}

/* =======================
   CONTAINER
======================= */
.container{
    width:90%;
    margin:40px auto;
    position:relative;
    z-index:2;
}

/* =======================
   WELCOME BOX
======================= */
.welcome-box{
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(15px);
    border:1px solid rgba(255,255,255,0.1);
    padding:40px;
    border-radius:25px;
    color:white;
    box-shadow:0 10px 30px rgba(0,0,0,0.2);
    margin-bottom:40px;

    animation: popIn 0.9s ease;
    transition:0.3s;
}

.welcome-box:hover{
    transform:translateY(-5px);
    box-shadow:0 15px 35px rgba(96,165,250,0.3);
}

@keyframes popIn{
    from{
        transform:scale(0.9);
        opacity:0;
    }
    to{
        transform:scale(1);
        opacity:1;
    }
}

.welcome-box h1{
    font-size:42px;
    margin-bottom:10px;
}

.welcome-box p{
    font-size:20px;
    color:#dbeafe;
}

.role{
    display:inline-block;
    margin-top:15px;
    background:#2563eb;
    padding:10px 18px;
    border-radius:30px;
    font-size:15px;
}

/* =======================
   MENU GRID
======================= */
.menu-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:25px;
}

/* =======================
   CARD
======================= */
.card{
    position:relative;
    background:rgba(255,255,255,0.12);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,0.1);
    padding:35px 25px;
    border-radius:25px;
    text-decoration:none;
    color:white;
    overflow:hidden;
    transition:0.4s;
    box-shadow:0 10px 25px rgba(0,0,0,0.15);

    opacity:0;
    transform:translateY(30px);
    animation: cardIn 0.8s ease forwards;
}

/* Glow Effect */
.card::before{
    content:'';
    position:absolute;
    top:-100%;
    left:-100%;
    width:250%;
    height:250%;
    background:linear-gradient(
        45deg,
        transparent,
        rgba(255,255,255,0.15),
        transparent
    );
    transform:rotate(25deg);
    transition:0.7s;
}

.card:hover::before{
    top:-40%;
    left:-40%;
}

.card:nth-child(1){
    animation-delay:0.1s;
}

.card:nth-child(2){
    animation-delay:0.2s;
}

.card:nth-child(3){
    animation-delay:0.3s;
}

.card:nth-child(4){
    animation-delay:0.4s;
}

@keyframes cardIn{
    to{
        opacity:1;
        transform:translateY(0);
    }
}

.card:hover{
    transform:translateY(-10px) scale(1.03);
    box-shadow:0 20px 40px rgba(0,0,0,0.25);
}

/* ICON */
.icon{
    width:70px;
    height:70px;
    display:flex;
    justify-content:center;
    align-items:center;
    border-radius:20px;
    margin-bottom:20px;
    font-size:28px;
    transition:0.3s;
}

.card:hover .icon{
    transform:rotate(8deg) scale(1.1);
}

.blue{
    background:#2563eb;
}

.green{
    background:#10b981;
}

.orange{
    background:#f59e0b;
}

.purple{
    background:#7c3aed;
}

/* TEXT */
.card h3{
    margin-bottom:12px;
    font-size:24px;
}

.card p{
    color:#dbeafe;
    line-height:1.6;
}

/* FOOTER */
.footer{
    text-align:center;
    margin-top:50px;
    color:white;
    opacity:0.8;
    font-size:14px;
}

/* RESPONSIVE */
@media(max-width:768px){

    body{
        cursor:auto;
    }

    .cursor,
    .cursor-follower{
        display:none;
    }

    .navbar{
        padding:20px;
    }

    .welcome-box h1{
        font-size:30px;
    }
}

</style>

</head>

<body>

<!-- CUSTOM CURSOR -->
<div class="cursor"></div>
<div class="cursor-follower"></div>

<!-- FLOAT BG -->
<div class="bg one"></div>
<div class="bg two"></div>

<!-- NAVBAR -->
<div class="navbar">

    <div class="logo">
        <i class="fa-solid fa-cash-register"></i>
        SI-KASIR
    </div>

    <a href="logout.php" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>

</div>

<!-- CONTAINER -->
<div class="container">

<!-- WELCOME -->
<div class="welcome-box">

    <h1>
        Selamat Datang, <?= $_SESSION['username']; ?>
    </h1>

    <p>
        Sistem Informasi Kasir Modern dan Responsive
    </p>

    <div class="role">
        Role : <b><?= $_SESSION['role']; ?></b>
    </div>

</div>

<!-- MENU -->
<div class="menu-grid">

<?php if($_SESSION['role'] == 'Admin'){ ?>

<a href="produk/index.php" class="card">
    <div class="icon blue">
        <i class="fa-solid fa-box"></i>
    </div>

    <h3>Kelola Produk</h3>

    <p>
        Tambah, edit, hapus dan kelola stok produk.
    </p>
</a>

<a href="laporan/index.php" class="card">
    <div class="icon green">
        <i class="fa-solid fa-chart-line"></i>
    </div>

    <h3>Laporan Penjualan</h3>

    <p>
        Lihat laporan transaksi dan produk best seller.
    </p>
</a>

<a href="user/index.php" class="card">
    <div class="icon orange">
        <i class="fa-solid fa-users"></i>
    </div>

    <h3>Manajemen User</h3>

    <p>
        Kelola akun admin dan akun kasir.
    </p>
</a>

<?php } ?>

<?php if($_SESSION['role'] == 'Kasir'){ ?>

<a href="transaksi/index.php" class="card">
    <div class="icon purple">
        <i class="fa-solid fa-cart-shopping"></i>
    </div>

    <h3>Transaksi Kasir</h3>

    <p>
        Lakukan transaksi penjualan barang dengan mudah.
    </p>
</a>

<?php } ?>

</div>

<!-- FOOTER -->
<div class="footer">
    © <?= date('Y'); ?> SI-KASIR | Created By Fajar Nr
</div>

</div>

<script>

/* =======================
   CUSTOM CURSOR
======================= */

const cursor = document.querySelector(".cursor");
const follower = document.querySelector(".cursor-follower");

document.addEventListener("mousemove", (e) => {

    cursor.style.left = e.clientX + "px";
    cursor.style.top = e.clientY + "px";

    follower.style.left = e.clientX + "px";
    follower.style.top = e.clientY + "px";

});

/* Hover semua tombol/card/link */
const hoverElements = document.querySelectorAll(
    "a, button, .card, .welcome-box"
);

hoverElements.forEach(el => {

    el.addEventListener("mouseenter", () => {
        cursor.classList.add("hover");
    });

    el.addEventListener("mouseleave", () => {
        cursor.classList.remove("hover");
    });

});

/* Click animation */
document.addEventListener("mousedown", () => {
    cursor.classList.add("click");
});

document.addEventListener("mouseup", () => {
    cursor.classList.remove("click");
});

</script>

</body>
</html>