<?php
session_start();
spl_autoload_register(fn($c) => require_once __DIR__ . "/classes/$c.php");
if (empty($_SESSION['user'])) { header('Location: index.php'); exit; }
$me = $_SESSION['user'];
$periode = (new Periode)->getAktif();
?><!DOCTYPE html><html lang="id"><head><meta charset="utf-8"><title>SPK TOPSIS</title>
<style>body{font-family:sans-serif;margin:0;display:flex}nav{background:#1e3a5f;color:#fff;width:200px;min-height:100vh;padding:15px}
nav a{display:block;color:#fff;text-decoration:none;padding:8px 0}main{padding:20px;flex:1}
table{border-collapse:collapse;width:100%}td,th{border:1px solid #ccc;padding:6px}th{background:#4a7bd8;color:#fff}
input,select,button{padding:6px;margin:2px}</style></head><body>
<nav><b>SPK TOPSIS</b><br><small>SDN Tengah 08 Jakarta</small><hr>
<a href="dashboard.php">Dashboard</a>
<?php if ($me['role'] === 'admin'): ?>
<a href="guru.php">Data Guru</a><a href="kriteria.php">Kriteria &amp; Bobot</a><a href="nilai.php">Input Nilai</a><a href="topsis.php">Proses &amp; Hasil TOPSIS</a>
<?php endif; ?>
<a href="laporan.php">Hasil &amp; Laporan</a><hr><small>Login: <?= htmlspecialchars($me['nama']) ?></small><a href="logout.php">Keluar</a></nav><main>
