CREATE DATABASE IF NOT EXISTS db_spk_guru; USE db_spk_guru;
CREATE TABLE user(id_user INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE, password VARCHAR(255), nama VARCHAR(100), role ENUM('admin','kepsek'));
CREATE TABLE guru(id_guru INT AUTO_INCREMENT PRIMARY KEY, nip VARCHAR(25) UNIQUE, nama_guru VARCHAR(100), jenis_kelamin VARCHAR(10), mata_pelajaran VARCHAR(50), jabatan VARCHAR(50), status VARCHAR(10) DEFAULT 'Aktif');
CREATE TABLE kriteria(id_kriteria INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(5), nama VARCHAR(100), bobot FLOAT, tipe ENUM('benefit','cost'));
CREATE TABLE periode(id_periode INT AUTO_INCREMENT PRIMARY KEY, tahun_ajaran VARCHAR(10), semester VARCHAR(10), status VARCHAR(10));
CREATE TABLE penilaian(id_penilaian INT AUTO_INCREMENT PRIMARY KEY, id_guru INT, id_kriteria INT, id_periode INT, id_user INT, nilai FLOAT, UNIQUE(id_guru,id_kriteria,id_periode));
CREATE TABLE hasil_topsis(id_hasil INT AUTO_INCREMENT PRIMARY KEY, id_guru INT, id_periode INT, jarak_positif FLOAT, jarak_negatif FLOAT, nilai_preferensi FLOAT, ranking INT);
CREATE TABLE laporan(id_laporan INT AUTO_INCREMENT PRIMARY KEY, id_user INT, judul_laporan VARCHAR(150), tanggal_cetak DATE);
-- password semua akun: password
INSERT INTO user(username,password,nama,role) VALUES
('admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Admin','admin'),
('kepsek','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','Kepala Sekolah','kepsek');
INSERT INTO guru(nip,nama_guru,jabatan) VALUES('198005122005012003','Siti Aminah, S.Pd','Guru Kelas 4'),('197908232003121002','Budi Santoso, S.Pd','Guru Kelas 5'),('198511202010012005','Rina Marlina, S.Pd','Guru Kelas 2'),('198203152008011044','Ahmad Fauzi, S.Pd.I','Guru PAI'),('199001102015032001','Dewi Lestari, S.Pd','Guru Kelas 1');
INSERT INTO kriteria(kode,nama,bobot,tipe) VALUES('C1','Kedisiplinan',0.25,'benefit'),('C2','Kompetensi Pedagogik',0.25,'benefit'),('C3','Hasil Belajar Siswa',0.20,'benefit'),('C4','Kepribadian dan Sosial',0.15,'benefit'),('C5','Tingkat Keterlambatan',0.15,'cost');
INSERT INTO periode(tahun_ajaran,semester,status) VALUES('2026/2027','Genap','Aktif');
