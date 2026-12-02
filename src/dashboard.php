<?php require 'header.php';
$top = array_slice((new HasilTOPSIS)->getHasil((int)($periode['id_periode'] ?? 0)), 0, 5); ?>
<h2>Dashboard</h2>
<p>Total guru: <b><?= count((new Guru)->getAll()) ?></b> | Kriteria: <b><?= count((new Kriteria)->getAll()) ?></b> | Periode aktif: <b><?= $periode['tahun_ajaran'] ?? '-' ?></b></p>
<h3>Ranking Sementara - 5 Guru Teratas</h3>
<table><tr><th>Peringkat</th><th>Nama Guru</th><th>Nilai Preferensi (Vi)</th></tr>
<?php foreach ($top as $h): ?><tr><td><?= $h['ranking'] ?></td><td><?= htmlspecialchars($h['nama_guru']) ?></td><td><?= round($h['nilai_preferensi'],4) ?></td></tr><?php endforeach; ?></table>
