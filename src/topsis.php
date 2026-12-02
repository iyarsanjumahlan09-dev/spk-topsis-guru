<?php require 'header.php'; $t = new HasilTOPSIS; $pid = (int)$periode['id_periode']; $msg = '';
if (isset($_POST['proses'])) $msg = $t->hitungTOPSIS($pid) ? 'Perhitungan selesai. Hasil tersimpan.' : 'Nilai belum diisi.';
?><h2>Proses dan Hasil TOPSIS</h2><p>Periode: <?= $periode['tahun_ajaran'] ?> - <?= $periode['semester'] ?></p>
<form method="post"><button name="proses">Proses Perhitungan TOPSIS</button></form><p style="color:green"><?= $msg ?></p>
<table><tr><th>Peringkat</th><th>Nama Guru</th><th>D+</th><th>D-</th><th>Nilai Preferensi (Vi)</th></tr>
<?php foreach ($t->getHasil($pid) as $h): ?><tr><td>#<?= $h['ranking'] ?></td><td><?= htmlspecialchars($h['nama_guru']) ?></td><td><?= round($h['jarak_positif'],3) ?></td><td><?= round($h['jarak_negatif'],3) ?></td><td><?= round($h['nilai_preferensi'],4) ?></td></tr><?php endforeach; ?></table>
<p><a href="laporan.php">Lihat Laporan</a></p>
