<?php
require_once 'Database.php';
class Penilaian {
    public function simpan(int $guru, int $kriteria, int $periode, int $user, float $nilai): bool {
        $sql = 'INSERT INTO penilaian(id_guru,id_kriteria,id_periode,id_user,nilai) VALUES(?,?,?,?,?) ON DUPLICATE KEY UPDATE nilai=VALUES(nilai), id_user=VALUES(id_user)';
        return Database::conn()->prepare($sql)->execute([$guru,$kriteria,$periode,$user,$nilai]);
    }
    // Mengembalikan [id_guru => [id_kriteria => nilai]]
    public function getMatriks(int $periode): array {
        $s = Database::conn()->prepare('SELECT * FROM penilaian WHERE id_periode=?');
        $s->execute([$periode]);
        $m = [];
        foreach ($s->fetchAll() as $r) $m[$r['id_guru']][$r['id_kriteria']] = (float)$r['nilai'];
        return $m;
    }
}
