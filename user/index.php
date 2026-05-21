<?php
session_start();
require '../koneksi.php';

// ==========================
// CEK LOGIN
// ==========================

if(!isset($_SESSION['username'])){

    header("Location: ../index.php");
    exit;

}

// ==========================
// CEK ROLE ADMIN
// ==========================

if($_SESSION['role'] !== 'Admin'){

    die("Akses ditolak!");

}

// ==========================
// AMBIL DATA USER
// ==========================

$user = $pdo->query("
    SELECT * FROM m_user
    ORDER BY id_user DESC
")->fetchAll();

?>

<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Manajemen User</title>

<link
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
rel="stylesheet"
/>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{

    min-height:100vh;

    background:
    linear-gradient(
    135deg,
    #0f172a,
    #1e3a8a,
    #2563eb
    );

    padding:30px;

}

.container{

    width:95%;
    margin:auto;

}

/* =========================
TOPBAR
========================= */

.topbar{

    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;

    margin-bottom:25px;

    background:rgba(255,255,255,0.1);

    backdrop-filter:blur(12px);

    border:
    1px solid rgba(255,255,255,0.1);

    padding:25px;

    border-radius:20px;

}

.topbar h1{

    color:white;
    font-size:34px;

}

.topbar h1 i{

    margin-right:10px;
    color:#93c5fd;

}

/* =========================
BUTTON
========================= */

.btn{

    text-decoration:none;

    padding:12px 18px;

    border-radius:10px;

    color:white;

    font-weight:bold;

    transition:0.3s;

    display:inline-block;

}

.btn:hover{

    transform:scale(1.05);

}

.back{

    background:#111827;
    margin-right:10px;

}

.back:hover{

    background:#374151;

}

.tambah{

    background:#10b981;

}

.tambah:hover{

    background:#059669;

}

.edit{

    background:#f59e0b;

}

.edit:hover{

    background:#d97706;

}

.hapus{

    background:#ef4444;

}

.hapus:hover{

    background:#dc2626;

}

/* =========================
CARD
========================= */

.card{

    background:rgba(255,255,255,0.12);

    backdrop-filter:blur(12px);

    border:
    1px solid rgba(255,255,255,0.1);

    border-radius:25px;

    padding:25px;

    box-shadow:
    0 10px 30px rgba(0,0,0,0.2);

}

/* =========================
TABLE
========================= */

table{

    width:100%;
    border-collapse:collapse;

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

    border-bottom:
    1px solid rgba(255,255,255,0.1);

}

table tr:hover td{

    background:rgba(255,255,255,0.15);

}

/* =========================
ROLE BADGE
========================= */

.role-admin{

    background:#2563eb;
    padding:8px 12px;
    border-radius:30px;
    font-size:13px;
    font-weight:bold;
    display:inline-block;

}

.role-kasir{

    background:#10b981;
    padding:8px 12px;
    border-radius:30px;
    font-size:13px;
    font-weight:bold;
    display:inline-block;

}

/* =========================
AKSI
========================= */

.aksi{

    display:flex;
    justify-content:center;
    gap:10px;
    flex-wrap:wrap;

}

/* =========================
RESPONSIVE
========================= */

@media(max-width:768px){

    .topbar{

        flex-direction:column;
        gap:20px;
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

<!-- TOPBAR -->

<div class="topbar">

<h1>

<i class="fa-solid fa-users"></i>
Manajemen User

</h1>

<div>

<a href="../dashboard.php" class="btn back">

<i class="fa-solid fa-house"></i>
Dashboard

</a>

<a href="tambah.php" class="btn tambah">

<i class="fa-solid fa-user-plus"></i>
Tambah User

</a>

</div>

</div>

<!-- CARD -->

<div class="card">

<table>

<tr>

<th>ID</th>
<th>Username</th>
<th>Role</th>
<th>Aksi</th>

</tr>

<?php foreach($user as $u): ?>

<tr>

<td>

<?= $u['id_user']; ?>

</td>

<td>

<?= $u['username']; ?>

</td>

<td>

<?php if($u['role'] == 'Admin'){ ?>

<span class="role-admin">

<i class="fa-solid fa-user-shield"></i>
Admin

</span>

<?php } else { ?>

<span class="role-kasir">

<i class="fa-solid fa-cash-register"></i>
Kasir

</span>

<?php } ?>

</td>

<td>

<div class="aksi">

<a
href="edit.php?id=<?= $u['id_user']; ?>"
class="btn edit"
>

<i class="fa-solid fa-pen-to-square"></i>
Edit

</a>

<a
href="hapus.php?id=<?= $u['id_user']; ?>"
class="btn hapus"
onclick="return confirm('Yakin ingin menghapus user ini?')"
>

<i class="fa-solid fa-trash"></i>
Hapus

</a>

</div>

</td>

</tr>

<?php endforeach; ?>

<?php if(count($user) == 0){ ?>

<tr>

<td colspan="4">

Belum ada data user

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>
</html>