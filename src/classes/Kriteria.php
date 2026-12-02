<?php
require_once 'Database.php';
class Kriteria {
    public function getAll(): array { return Database::conn()->query('SELECT * FROM kriteria ORDER BY kode')->fetchAll(); }
    public function create(array $d): bool {
        return Database::conn()->prepare('INSERT INTO kriteria(kode,nama,bobot,tipe) VALUES(?,?,?,?)')->execute([$d['kode'],$d['nama'],$d['bobot'],$d['tipe']]);
    }
    public function update(array $d): bool {
        return Database::conn()->prepare('UPDATE kriteria SET kode=?,nama=?,bobot=?,tipe=? WHERE id_kriteria=?')->execute([$d['kode'],$d['nama'],$d['bobot'],$d['tipe'],$d['id_kriteria']]);
    }
    public function delete(int $id): bool { return Database::conn()->prepare('DELETE FROM kriteria WHERE id_kriteria=?')->execute([$id]); }
}
