<?php require 'header.php'; $l = new Laporan; $hasil = $l->tampilkanRanking((int)$periode['id_periode']);
if (isset($_POST['cetak'])) $l->cetakLaporan((int)$me['id_user']); ?>
<h2>Hasil Ranking Guru Terbaik</h2>
<?php if ($hasil): ?><h3>Terbaik: <?= htmlspecialchars($hasil[0]['nama_guru']) ?> (Vi = <?= round($hasil[0]['nilai_preferensi'],4) ?>)</h3><?php endif; ?>
<table><tr><th>Peringkat</th><th>Nama Guru</th><th>Nilai Preferensi (Vi)</th></tr>
<?php foreach ($hasil as $h): ?><tr><td>#<?= $h['ranking'] ?></td><td><?= htmlspecialchars($h['nama_guru']) ?></td><td><?= round($h['nilai_preferensi'],4) ?></td></tr><?php endforeach; ?></table>
<form method="post" onsubmit="setTimeout(()=>window.print(),300)"><button name="cetak">Cetak Laporan</button></form>
