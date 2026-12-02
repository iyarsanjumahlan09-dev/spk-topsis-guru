<?php require 'header.php';
$gurus = (new Guru)->getAll(); $krit = (new Kriteria)->getAll(); $pen = new Penilaian; $pid = (int)$periode['id_periode'];
if (isset($_POST['nilai'])) {
    foreach ($_POST['nilai'] as $g => $row) foreach ($row as $k => $v) $pen->simpan((int)$g, (int)$k, $pid, (int)$me['id_user'], (float)$v);
    echo '<p style="color:green">Nilai tersimpan.</p>';
}
$m = $pen->getMatriks($pid); ?>
<h2>Input Nilai Kinerja Guru</h2><p>Periode: <?= $periode['tahun_ajaran'] ?> - <?= $periode['semester'] ?></p>
<form method="post"><table><tr><th>Nama Guru</th><?php foreach ($krit as $k) echo "<th>{$k['kode']}</th>"; ?></tr>
<?php foreach ($gurus as $g): ?><tr><td><?= htmlspecialchars($g['nama_guru']) ?></td>
<?php foreach ($krit as $k): ?><td><input type="number" step="0.01" size="4" name="nilai[<?= $g['id_guru'] ?>][<?= $k['id_kriteria'] ?>]" value="<?= $m[$g['id_guru']][$k['id_kriteria']] ?? '' ?>" required></td><?php endforeach; ?></tr><?php endforeach; ?></table>
<button>Simpan Nilai</button></form>
