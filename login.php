<?php
session_start();

require_once "classes/Admin.php";
require_once "classes/Member.php";

// ambil data dari form (pakai ?? biar aman kalau kosong)
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$role     = $_POST['role'] ?? '';

// cek role dan buat object (polymorphism)
if ($role == "admin") {
    $user = new Admin($username, $password);
} else {
    $user = new Member($username, $password);
}

// simpan object ke session
$_SESSION['user'] = serialize($user);?>

<!DOCTYPE html>
<html>
<head>
<title>Login Berhasil</title>

<style>
body{
    font-family: Arial;
    background: linear-gradient(135deg, #fbc2eb, #fcd5ce);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.box{
    background:white;
    padding:30px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

.success{
    color:green;
    font-size:18px;
}

a{
    display:inline-block;
    margin-top:15px;
    padding:10px 20px;
    background:#007bff;
    color:white;
    text-decoration:none;
    border-radius:5px;
}
</style>
</head>

<body>

<div class="box">

<h2>✅ Login Berhasil</h2>

<p class="success"><?= $user->login(); ?></p>

<a href="index.php">Kembali ke Login</a>

</div>

</body>
</html>
