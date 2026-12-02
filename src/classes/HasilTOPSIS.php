<?php
require_once 'Database.php';
require_once 'Penilaian.php';
require_once 'Kriteria.php';
class HasilTOPSIS {
    private array $X = [], $R = [], $Y = [], $Aplus = [], $Aminus = [];
    private array $kriteria = [];

    public function normalisasi(): array {           // r_ij = x_ij / sqrt(sum x_ij^2)
        foreach ($this->kriteria as $k) {
            $id = $k['id_kriteria'];
            $sum = 0; foreach ($this->X as $row) $sum += $row[$id] ** 2;
            $akar = sqrt($sum) ?: 1;
            foreach ($this->X as $g => $row) $this->R[$g][$id] = $row[$id] / $akar;
        }
        return $this->R;
    }
    public function pembobotan(): array {            // y_ij = w_j * r_ij
        foreach ($this->kriteria as $k)
            foreach ($this->R as $g => $row) $this->Y[$g][$k['id_kriteria']] = $row[$k['id_kriteria']] * $k['bobot'];
        return $this->Y;
    }
    public function solusiIdeal(): array {           // A+ dan A-
        foreach ($this->kriteria as $k) {
            $id = $k['id_kriteria'];
            $kol = array_column($this->Y, $id);
            $benefit = $k['tipe'] === 'benefit';
            $this->Aplus[$id]  = $benefit ? max($kol) : min($kol);
            $this->Aminus[$id] = $benefit ? min($kol) : max($kol);
        }
        return [$this->Aplus, $this->Aminus];
    }
    public function hitungJarak(): array {           // D+ dan D-
        $hasil = [];
        foreach ($this->Y as $g => $row) {
            $dp = $dm = 0;
            foreach ($row as $id => $y) {
                $dp += ($y - $this->Aplus[$id]) ** 2;
                $dm += ($y - $this->Aminus[$id]) ** 2;
            }
            $hasil[$g] = [sqrt($dp), sqrt($dm)];
        }
        return $hasil;
    }
    public function hitungPreferensi(array $jarak): array {   // V = D- / (D+ + D-)
        $v = [];
        foreach ($jarak as $g => [$dp, $dm]) $v[$g] = ($dp + $dm) ? $dm / ($dp + $dm) : 0;
        return $v;
    }
    public function hitungTOPSIS(int $periode): bool {
        $this->X = (new Penilaian)->getMatriks($periode);
        $this->kriteria = (new Kriteria)->getAll();
        if (!$this->X) return false;
        $this->normalisasi(); $this->pembobotan(); $this->solusiIdeal();
        $jarak = $this->hitungJarak();
        $v = $this->hitungPreferensi($jarak);
        arsort($v);
        $db = Database::conn();
        $db->prepare('DELETE FROM hasil_topsis WHERE id_periode=?')->execute([$periode]);
        $rank = 1;
        foreach ($v as $g => $nilai) {
            $db->prepare('INSERT INTO hasil_topsis(id_guru,id_periode,jarak_positif,jarak_negatif,nilai_preferensi,ranking) VALUES(?,?,?,?,?,?)')
               ->execute([$g,$periode,$jarak[$g][0],$jarak[$g][1],$nilai,$rank++]);
        }
        return true;
    }
    public function getHasil(int $periode): array {
        $s = Database::conn()->prepare('SELECT h.*, g.nama_guru FROM hasil_topsis h JOIN guru g USING(id_guru) WHERE id_periode=? ORDER BY ranking');
        $s->execute([$periode]);
        return $s->fetchAll();
    }
}
