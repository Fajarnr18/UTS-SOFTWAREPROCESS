<?php
session_start();
require 'koneksi.php';

$error = "";

/* =========================
   INIT SESSION SAFETY
========================= */
if(!isset($_SESSION['login_attempt'])){
    $_SESSION['login_attempt'] = [];
}

if(!isset($_SESSION['last_attempt'])){
    $_SESSION['last_attempt'] = [];
}

if(isset($_POST['login'])){

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $block_time = 300;

    if(!isset($_SESSION['login_attempt'][$username])){
        $_SESSION['login_attempt'][$username] = 0;
    }

    if(!isset($_SESSION['last_attempt'][$username])){
        $_SESSION['last_attempt'][$username] = 0;
    }

    // BLOCK CHECK
    if(
        $_SESSION['login_attempt'][$username] >= 5 &&
        (time() - $_SESSION['last_attempt'][$username]) < $block_time
    ){

        $sisa = $block_time - (time() - $_SESSION['last_attempt'][$username]);

        $error = "Username diblok sementara (" . ceil($sisa / 60) . " menit)";

    } else {

        if(empty($username) || empty($password)){

            $error = "Username & Password wajib diisi!";

        } else {

            $query = $pdo->prepare("SELECT * FROM m_user WHERE username=?");
            $query->execute([$username]);
            $user = $query->fetch();

            if($user && password_verify($password, $user['password'])){

                $_SESSION['login_attempt'][$username] = 0;

                $_SESSION['id_user'] = $user['id_user'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header("Location: dashboard.php");
                exit;

            } else {

                $_SESSION['login_attempt'][$username]++;
                $_SESSION['last_attempt'][$username] = time();

                $error = "Login gagal! Username / password salah!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SI-KASIR LOGIN</title>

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
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg,#0f172a,#1e3a8a,#2563eb);
    overflow:hidden;
}

/* =========================
   BACKGROUND FLOAT
========================= */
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

/* =========================
   CARD LOGIN
========================= */
.card{
    width:370px;
    padding:30px;
    border-radius:18px;
    background:rgba(255,255,255,0.12);
    backdrop-filter: blur(15px);
    border:1px solid rgba(255,255,255,0.2);
    box-shadow:0 20px 40px rgba(0,0,0,0.3);
    color:white;

    animation: fadeIn 0.8s ease;
    position:relative;
    z-index:10;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

h1{
    text-align:center;
    margin-bottom:20px;
    letter-spacing:2px;
}

/* INPUT */
input{
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:10px;
    outline:none;
    background:rgba(255,255,255,0.9);
    transition:0.3s;
}

input:focus{
    transform:scale(1.03);
    box-shadow:0 0 12px rgba(37,99,235,0.7);
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    margin-top:18px;
    border:none;
    border-radius:10px;
    background:linear-gradient(90deg,#2563eb,#1d4ed8);
    color:white;
    font-weight:bold;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    transform:translateY(-2px);
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

/* LOADING EFFECT */
button.loading{
    pointer-events:none;
    opacity:0.7;
}

button.loading::after{
    content:" ⏳";
}

/* ERROR */
.error{
    margin-top:15px;
    text-align:center;
    color:#ff6b6b;
    font-size:14px;
    animation: shake 0.4s;
}

@keyframes shake{
    0%,100%{transform:translateX(0);}
    25%{transform:translateX(-5px);}
    50%{transform:translateX(5px);}
    75%{transform:translateX(-5px);}
}

/* TOAST */
.toast{
    position:fixed;
    top:20px;
    right:-400px;
    background:linear-gradient(90deg,#ef4444,#dc2626);
    color:white;
    padding:12px 18px;
    border-radius:10px;
    font-weight:bold;
    transition:0.5s;
    box-shadow:0 10px 25px rgba(0,0,0,0.3);
}

.toast.show{
    right:20px;
}

</style>
</head>

<body>

<div class="bg one"></div>
<div class="bg two"></div>

<!-- TOAST ERROR -->
<?php if($error != ""): ?>
<div class="toast show" id="toast">
    <?= $error ?>
</div>
<?php endif; ?>

<div class="card">

    <h1>SI-KASIR</h1>

    <form method="POST" id="loginForm">

        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">

        <button type="submit" name="login" id="btnLogin">
            LOGIN
        </button>

    </form>

</div>

<script>

// loading animation
const form = document.getElementById("loginForm");
const btn = document.getElementById("btnLogin");

form.addEventListener("submit", function(){
    btn.classList.add("loading");
});

// auto hide toast
const toast = document.getElementById("toast");

if(toast){
    setTimeout(()=>{
        toast.classList.remove("show");
    }, 3000);
}

</script>

</body>
</html>