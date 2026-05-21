<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

$id = $_GET['id'];

$query = $pdo->prepare("
    SELECT * FROM m_produk
    WHERE id_produk=?
");

$query->execute([$id]);
$data = $query->fetch();

if(!$data){
    die("Produk tidak ditemukan!");
}

$error = "";
$success = "";

if(isset($_POST['update'])){

    $nama = trim($_POST['nama_produk']);
    $harga = $_POST['harga_jual'];
    $stok_baru = $_POST['stok'];
    $keterangan = trim($_POST['keterangan']);

    if($nama == "" || $harga == "" || $stok_baru == ""){
        $error = "Data produk tidak lengkap, semua kolom wajib diisi!";
    } elseif($harga < 0){
        $error = "Harga harus berupa angka positif!";
    } elseif($stok_baru < 0){
        $error = "Stok tidak boleh negatif!";
    } else {

        $stok_lama = $data['stok'];

        $update = $pdo->prepare("
            UPDATE m_produk
            SET nama_produk=?, harga_jual=?, stok=?
            WHERE id_produk=?
        ");

        $update->execute([
            $nama,
            $harga,
            $stok_baru,
            $id
        ]);

        if($stok_baru != $stok_lama){

            $selisih = $stok_baru - $stok_lama;
            $tipe = ($selisih > 0) ? 'Masuk' : 'Keluar';
            $jumlah = abs($selisih);

            $log = $pdo->prepare("
                INSERT INTO t_log_stok
                (id_produk,jumlah,tipe,keterangan)
                VALUES(?,?,?,?)
            ");

            $log->execute([
                $id,
                $jumlah,
                $tipe,
                $keterangan
            ]);
        }

        $success = "Produk berhasil diupdate!";

        // refresh data
        $query->execute([$id]);
        $data = $query->fetch();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>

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
    background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
    color:white;
    overflow:hidden;
}

/* CARD */
.card{
    width:450px;
    padding:30px;
    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(18px);
    border:1px solid rgba(255,255,255,0.25);
    border-radius:18px;
    box-shadow:0 20px 40px rgba(0,0,0,0.35);
    animation: pop 0.6s ease;
    position:relative;
    z-index:10;
}

@keyframes pop{
    from{transform:scale(0.8);opacity:0;}
    to{transform:scale(1);opacity:1;}
}

h2{
    text-align:center;
    margin-bottom:18px;
}

/* INPUT */
input, textarea{
    width:100%;
    padding:12px;
    margin-top:12px;
    border:none;
    border-radius:10px;
    outline:none;
    background:rgba(255,255,255,0.92);
    font-size:14px;
    transition:0.25s;
}

textarea{
    resize:none;
    height:80px;
}

input:focus, textarea:focus{
    transform:scale(1.02);
    box-shadow:0 0 15px rgba(37,99,235,0.7);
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
    box-shadow:0 10px 20px rgba(0,0,0,0.3);
}

/* ERROR */
.error{
    margin-top:12px;
    text-align:center;
    color:#ff6b6b;
    font-size:13px;
}

/* BACK BUTTON */
.back{
    display:block;
    text-align:center;
    margin-top:15px;
    padding:10px;
    border-radius:10px;
    text-decoration:none;
    color:white;
    background:rgba(255,255,255,0.2);
    transition:0.3s;
}

.back:hover{
    background:rgba(255,255,255,0.3);
}

/* FLOAT BG */
.bg{
    position:absolute;
    width:280px;
    height:280px;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
    filter:blur(50px);
    z-index:0;
    animation: float 6s infinite ease-in-out;
}

.bg.one{top:10%;left:10%;}
.bg.two{bottom:10%;right:10%;animation-delay:2s;}

@keyframes float{
    0%,100%{transform:translateY(0);}
    50%{transform:translateY(-35px);}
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
</style>

</head>

<body>

<div class="bg one"></div>
<div class="bg two"></div>

<!-- TOAST SUCCESS -->
<?php if($success != ""): ?>
<div class="toast show" id="toast">
    <?= $success ?>
</div>
<?php endif; ?>

<div class="card">

    <h2>✏️ Edit Produk</h2>

    <form method="POST">

        <input type="text" name="nama_produk" value="<?= $data['nama_produk']; ?>">

        <input type="number" name="harga_jual" value="<?= $data['harga_jual']; ?>">

        <input type="number" name="stok" value="<?= $data['stok']; ?>">

        <textarea name="keterangan" placeholder="Keterangan perubahan stok"></textarea>

        <button type="submit" name="update">
            Update Produk
        </button>

    </form>

    <div class="error">
        <?= $error ?>
    </div>

    <!-- BACK BUTTON -->
    <a href="index.php" class="back">
        ← Kembali ke Dashboard Admin
    </a>

</div>

<script>
const toast = document.getElementById("toast");

if(toast){
    setTimeout(()=>{
        toast.classList.remove("show");
    }, 2500);
}
</script>

</body>
</html>