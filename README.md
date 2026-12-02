# SPK Pemilihan Guru Terbaik (Metode TOPSIS)
Sistem Pendukung Keputusan pemilihan guru dengan kinerja terbaik - SDN Tengah 08 Jakarta Timur.

## Anggota Tim
- (isi nama) - feature/login
- (isi nama) - feature/data-guru
- (isi nama) - feature/kriteria-bobot
- (isi nama) - feature/input-nilai
- (isi nama) - feature/topsis-laporan

## Struktur
- `src/classes/` : User, Guru, Kriteria, Periode, Penilaian, HasilTOPSIS, Laporan (sesuai class diagram)
- `src/*.php` : halaman web
- `database/db_spk_guru.sql` : struktur dan data awal
- `docs/` : use case, activity, sequence, class diagram, mockup

## Cara Menjalankan
1. Install XAMPP, nyalakan Apache dan MySQL
2. Import `database/db_spk_guru.sql` lewat phpMyAdmin
3. Salin folder `src` ke `htdocs/spk-topsis-guru/`
4. Buka http://localhost/spk-topsis-guru/index.php
5. Login: `admin` / `password` atau `kepsek` / `password`
