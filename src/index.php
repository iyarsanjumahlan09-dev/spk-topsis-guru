<?php
session_start();
spl_autoload_register(fn($c) => require_once __DIR__ . "/classes/$c.php");
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ((new User)->login($_POST['username'], $_POST['password'])) { header('Location: dashboard.php'); exit; }
    $err = 'Username atau password salah.';
}
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>Login SPK TOPSIS</title></head>
<body style="font-family:sans-serif;max-width:340px;margin:80px auto">
<h2>Masuk ke Akun</h2><p>SPK Pemilihan Guru Terbaik - SDN Tengah 08</p>
<?php if ($err) echo "<p style='color:red'>$err</p>"; ?>
<form method="post">Username<br><input name="username" required style="width:100%"><br><br>
Password<br><input type="password" name="password" required style="width:100%"><br><br>
<button style="width:100%;padding:8px">Masuk</button></form></body></html>
