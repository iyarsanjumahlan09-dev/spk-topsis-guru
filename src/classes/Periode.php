<?php
require_once 'Database.php';
class Periode {
    public function getAll(): array { return Database::conn()->query('SELECT * FROM periode')->fetchAll(); }
    public function getAktif(): array { return Database::conn()->query("SELECT * FROM periode WHERE status='Aktif' LIMIT 1")->fetch() ?: []; }
    public function create(array $d): bool {
        return Database::conn()->prepare('INSERT INTO periode(tahun_ajaran,semester,status) VALUES(?,?,?)')->execute([$d['tahun_ajaran'],$d['semester'],$d['status']]);
    }
}
