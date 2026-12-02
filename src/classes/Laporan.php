<?php
require_once 'HasilTOPSIS.php';
class Laporan {
    public function tampilkanRanking(int $periode): array { return (new HasilTOPSIS)->getHasil($periode); }
    public function cetakLaporan(int $idUser): void {
        Database::conn()->prepare('INSERT INTO laporan(id_user,judul_laporan,tanggal_cetak) VALUES(?,?,CURDATE())')
            ->execute([$idUser, 'Laporan Pemilihan Guru Terbaik']);
    }
}
