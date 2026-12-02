<?php
require_once 'Database.php';
class Guru {
    public function getAll(): array { return Database::conn()->query('SELECT * FROM guru ORDER BY id_guru')->fetchAll(); }
    public function create(array $d): bool {
        return Database::conn()->prepare('INSERT INTO guru(nip,nama_guru,jabatan) VALUES(?,?,?)')->execute([$d['nip'],$d['nama_guru'],$d['jabatan']]);
    }
    public function update(array $d): bool {
        return Database::conn()->prepare('UPDATE guru SET nip=?,nama_guru=?,jabatan=? WHERE id_guru=?')->execute([$d['nip'],$d['nama_guru'],$d['jabatan'],$d['id_guru']]);
    }
    public function delete(int $id): bool { return Database::conn()->prepare('DELETE FROM guru WHERE id_guru=?')->execute([$id]); }
}
