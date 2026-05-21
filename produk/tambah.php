<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

$error = "";
$success = "";
$show_button = false;

if(isset($_POST['simpan'])){

    $nama = trim($_POST['nama_produk']);
    $harga = $_POST['harga_jual'];
    $stok = $_POST['stok'];

    if($nama == "" || $harga == "" || $stok == ""){
        $error = "Data produk tidak lengkap, semua kolom wajib diisi!";
    } elseif($harga < 0){
        $error = "Harga harus berupa angka positif!";
    } elseif($stok < 0){
        $error = "Stok tidak boleh negatif!";
    } else {

        $query = $pdo->prepare("
            INSERT INTO m_produk
            (nama_produk,harga_jual,stok)
            VALUES(?,?,?)
        ");

        $query->execute([$nama,$harga,$stok]);

        $id_produk = $pdo->lastInsertId();

        $log = $pdo->prepare("
            INSERT INTO t_log_stok
            (id_produk,jumlah,tipe,keterangan)
            VALUES(?,?,?,?)
        ");

        $log->execute([
            $id_produk,
            $stok,
            'Masuk',
            'Stok Awal Produk'
        ]);

        $success = "Produk berhasil ditambahkan!";
        $show_button = true;

        // reset form
        $_POST = [];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Produk</title>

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

/* CARD */
.card{
    width:420px;
    padding:30px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(16px);
    border:1px solid rgba(255,255,255,0.25);
    border-radius:18px;
    box-shadow:0 20px 40px rgba(0,0,0,0.3);
    animation: pop 0.6s ease;
    position:relative;
    z-index:10;
}

@keyframes pop{
    from{opacity:0; transform:scale(0.8);}
    to{opacity:1; transform:scale(1);}
}

h2{
    text-align:center;
    margin-bottom:18px;
}

/* INPUT */
input{
    width:100%;
    padding:12px;
    margin-top:12px;
    border:none;
    border-radius:10px;
    outline:none;
    background:rgba(255,255,255,0.92);
}

input:focus{
    transform:scale(1.02);
    box-shadow:0 0 12px rgba(0,170,255,0.6);
}

/* BUTTON */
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
    transform:translateY(-2px);
}

/* ERROR */
.error{
    margin-top:12px;
    color:#ff6b6b;
    text-align:center;
    font-size:13px;
    animation: shake 0.4s;
}

@keyframes shake{
    0%,100%{transform:translateX(0);}
    25%{transform:translateX(-5px);}
    50%{transform:translateX(5px);}
    75%{transform:translateX(-5px);}
}

/* FLOAT BG */
.bg{
    position:absolute;
    width:300px;
    height:300px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
    filter:blur(40px);
    animation: float 6s infinite ease-in-out;
    z-index:0;
}

.bg.one{top:10%;left:10%;}
.bg.two{bottom:10%;right:10%;animation-delay:2s;}

@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-30px);}
}

/* TOAST */
.toast{
    position:fixed;
    top:20px;
    right:-400px;
    background:linear-gradient(90deg,#10b981,#059669);
    color:white;
    padding:15px 20px;
    border-radius:12px;
    font-weight:bold;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
    transition:0.5s;
    z-index:9999;
}

.toast.show{
    right:20px;
}

.toast::before{
    content:"✔";
    margin-right:10px;
}

/* BUTTON AFTER SUCCESS */
.back-btn{
    display:inline-block;
    width:100%;
    text-align:center;
    margin-top:10px;
    padding:12px;
    border-radius:10px;
    background: linear-gradient(90deg,#f59e0b,#d97706);
    color:white;
    text-decoration:none;
    font-weight:bold;
    transition:0.3s;
}

.back-btn:hover{
    transform:scale(1.05);
}
</style>

</head>

<body>

<div class="bg one"></div>
<div class="bg two"></div>

<!-- TOAST -->
<?php if($success != ""): ?>
<div class="toast show">
    <?= $success ?>
</div>
<?php endif; ?>

<div class="card">

    <h2>➕ Tambah Produk</h2>

    <form method="POST">

        <input type="text" name="nama_produk" placeholder="Nama Produk">
        <input type="number" name="harga_jual" placeholder="Harga Jual">
        <input type="number" name="stok" placeholder="Stok Produk">

        <button type="submit" name="simpan">
            Simpan Produk
        </button>

    </form>

    <div class="error">
        <?= $error ?>
    </div>

    <!-- ✅ BUTTON KEMBALI MUNCUL SETELAH SUCCESS -->
    <?php if($show_button): ?>
        <a href="../dashboard.php" class="back-btn">
            🏠 Kembali ke Dashboard Admin
        </a>
    <?php endif; ?>

</div>

</body>
</html>