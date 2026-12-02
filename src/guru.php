<?php require 'header.php'; $g = new Guru;
if (isset($_POST['tambah'])) $g->create($_POST);
if (isset($_GET['hapus'])) { $g->delete((int)$_GET['hapus']); header('Location: guru.php'); exit; }
?><h2>Data Guru</h2>
<form method="post"><input name="nip" placeholder="NIP" required><input name="nama_guru" placeholder="Nama Guru" required><input name="jabatan" placeholder="Jabatan/Mapel"><button name="tambah">+ Tambah Guru</button></form>
<table><tr><th>No</th><th>NIP</th><th>Nama Guru</th><th>Jabatan</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($g->getAll() as $i => $r): ?><tr><td><?= $i+1 ?></td><td><?= $r['nip'] ?></td><td><?= htmlspecialchars($r['nama_guru']) ?></td><td><?= htmlspecialchars($r['jabatan']) ?></td><td><?= $r['status'] ?></td>
<td><a href="?hapus=<?= $r['id_guru'] ?>" onclick="return confirm('Hapus?')">Hapus</a></td></tr><?php endforeach; ?></table>
