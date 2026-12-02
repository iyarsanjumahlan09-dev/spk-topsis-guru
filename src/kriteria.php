<?php require 'header.php'; $k = new Kriteria;
if (isset($_POST['simpan'])) $k->create($_POST);
if (isset($_GET['hapus'])) { $k->delete((int)$_GET['hapus']); header('Location: kriteria.php'); exit; }
?><h2>Kriteria &amp; Bobot</h2>
<form method="post"><input name="kode" placeholder="Kode (C6)" required><input name="nama" placeholder="Nama Kriteria" required><input name="bobot" type="number" step="0.01" placeholder="Bobot" required>
<select name="tipe"><option value="benefit">Benefit</option><option value="cost">Cost</option></select><button name="simpan">Simpan</button></form>
<table><tr><th>Kode</th><th>Nama</th><th>Bobot</th><th>Tipe</th><th>Aksi</th></tr>
<?php foreach ($k->getAll() as $r): ?><tr><td><?= $r['kode'] ?></td><td><?= htmlspecialchars($r['nama']) ?></td><td><?= $r['bobot'] ?></td><td><?= $r['tipe'] ?></td>
<td><a href="?hapus=<?= $r['id_kriteria'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td></tr><?php endforeach; ?></table>
