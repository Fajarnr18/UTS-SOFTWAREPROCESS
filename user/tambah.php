<?php
session_start();
require '../koneksi.php';

if($_SESSION['role'] !== 'Admin'){
    die("Akses ditolak!");
}

$error = "";
$success = "";

if(isset($_POST['simpan'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role = trim($_POST['role']);

    if($username == "" || $password == "" || $role == ""){
        $error = "Data user tidak lengkap, semua kolom wajib diisi!";
    } else {

        $cek = $pdo->prepare("
            SELECT * FROM m_user
            WHERE username=?
        ");

        $cek->execute([$username]);

        if($cek->rowCount() > 0){
            $error = "Username sudah digunakan, silakan pilih yang lain.";
        } else {

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $insert = $pdo->prepare("
                INSERT INTO m_user
                (username,password,role)
                VALUES(?,?,?)
            ");

            $insert->execute([
                $username,
                $hash,
                $role
            ]);

            $success = "User berhasil ditambahkan!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah User</title>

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

    /* 💙 BLUE MODERN BACKGROUND */
    background: linear-gradient(135deg, #1e3c72, #2a5298);
}

.card{
    width:420px;
    padding:32px;
    border-radius:18px;

    background: rgba(255,255,255,0.12);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);

    border:1px solid rgba(255,255,255,0.25);
    box-shadow:0 15px 35px rgba(0,0,0,0.25);

    animation: fadeIn 0.6s ease;
}

@keyframes fadeIn{
    from{
        opacity:0;
        transform: translateY(20px);
    }
    to{
        opacity:1;
        transform: translateY(0);
    }
}

h2{
    text-align:center;
    color:white;
    margin-bottom:22px;
    font-size:26px;
    letter-spacing:1px;
}

input, select{
    width:100%;
    padding:12px 14px;
    margin-top:12px;

    border:none;
    border-radius:10px;

    outline:none;
    font-size:14px;

    background: rgba(255,255,255,0.92);
    transition:0.25s ease;
}

input:focus, select:focus{
    transform: scale(1.02);
    box-shadow:0 0 12px rgba(0,170,255,0.6);
}

button{
    width:100%;
    padding:12px;
    margin-top:18px;

    border:none;
    border-radius:10px;

    background: linear-gradient(90deg, #00c6ff, #0072ff);
    color:white;

    font-weight:bold;
    cursor:pointer;

    transition:0.3s;
}

button:hover{
    transform: translateY(-2px);
    box-shadow:0 12px 25px rgba(0,114,255,0.4);
}

.error{
    margin-top:14px;
    color:#ff6b6b;
    font-size:13px;
    text-align:center;
}

.success{
    margin-top:14px;
    color:#00ffb3;
    font-size:13px;
    text-align:center;
}

.back{
    display:block;
    margin-top:16px;
    text-align:center;

    color:white;
    text-decoration:none;
    font-size:13px;

    opacity:0.85;
}

.back:hover{
    opacity:1;
}
</style>

</head>

<body>

<div class="card">

    <h2>Tambah User</h2>

    <form method="POST">

        <input
            type="text"
            name="username"
            placeholder="Masukkan Username"
        >

        <input
            type="password"
            name="password"
            placeholder="Masukkan Password"
        >

        <select name="role">

            <option value="">
                -- Pilih Role --
            </option>

            <option value="Admin">
                Admin
            </option>

            <option value="Kasir">
                Kasir
            </option>

        </select>

        <button type="submit" name="simpan">
            Simpan User
        </button>

    </form>

    <div class="error">
        <?= $error ?>
    </div>

    <div class="success">
        <?= $success ?>
    </div>

    <a href="index.php" class="back">
        ← Kembali
    </a>

</div>

</body>
</html>