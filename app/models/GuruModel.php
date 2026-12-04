<?php

require_once __DIR__ . '/../config/Database.php';

class GuruModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function countAll() {
        return (int) $this->conn->query('SELECT COUNT(*) FROM guru')->fetch_row()[0];
    }

    public function statistik($id_guru) {
        $stmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total_laporan,
                    COUNT(DISTINCT p.id_siswa) AS total_siswa,
                    COALESCE(SUM(kt.point), 0) AS total_poin
             FROM pelanggaran p
             JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             WHERE p.id_guru = ?"
        );
        $stmt->bind_param('i', $id_guru);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_assoc();

        return $hasil ?: ['total_laporan' => 0, 'total_siswa' => 0, 'total_poin' => 0];
    }

    public function laporan($id_guru, $limit = 6) {
        $limit = max(1, (int) $limit);
        $stmt = $this->conn->prepare(
            "SELECT p.id_pelanggaran, p.tanggal, p.keterangan, s.nama AS nama_siswa, kl.nama_kelas,
                    kt.nama_pelanggaran, kt.point
             FROM pelanggaran p
             JOIN siswa s ON s.id_siswa = p.id_siswa
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             WHERE p.id_guru = ?
             ORDER BY p.tanggal DESC, p.id_pelanggaran DESC
             LIMIT {$limit}"
        );
        $stmt->bind_param('i', $id_guru);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

        return $hasil;
    }

    public function riwayatLengkap($id_guru) {
        $stmt = $this->conn->prepare(
            "SELECT p.id_pelanggaran, p.tanggal, p.keterangan, s.nama AS nama_siswa, s.nis,
                    kl.nama_kelas, kt.nama_pelanggaran, kt.point
             FROM pelanggaran p
             JOIN siswa s ON s.id_siswa = p.id_siswa
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             WHERE p.id_guru = ?
             ORDER BY p.tanggal DESC, p.id_pelanggaran DESC"
        );
        $stmt->bind_param('i', $id_guru);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function searchSiswa($keyword, $id_kelas = 0) {
        $cari = '%' . $keyword . '%';
        $stmt = $this->conn->prepare(
            "SELECT s.id_siswa, s.nama, s.nis, kl.nama_kelas,
                    COALESCE((SELECT SUM(kt.point)
                              FROM pelanggaran p
                              JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
                              WHERE p.id_siswa = s.id_siswa), 0) AS total_poin
             FROM siswa s
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             WHERE (s.nama LIKE ? OR s.nis LIKE ?)
               AND (? = 0 OR s.id_kelas = ?)
             ORDER BY s.nama ASC
             LIMIT 25"
        );
        $stmt->bind_param('ssii', $cari, $cari, $id_kelas, $id_kelas);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllKelas() {
        return $this->conn->query('SELECT * FROM kelas ORDER BY nama_kelas ASC')->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllKategori() {
        return $this->conn->query(
            'SELECT * FROM kategori_pelanggaran ORDER BY nama_pelanggaran ASC'
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function tambahPelanggaran($id_siswa, $id_kategori, $id_guru, $tanggal, $keterangan) {
        $stmt = $this->conn->prepare(
            'INSERT INTO pelanggaran (id_siswa, id_kategori, id_guru, tanggal, keterangan)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('iiiss', $id_siswa, $id_kategori, $id_guru, $tanggal, $keterangan);
        return $stmt->execute();
    }

    public function getPelanggaranGuru($id, $id_guru) {
        $stmt = $this->conn->prepare(
            'SELECT p.*, s.nama AS nama_siswa, s.nis, kl.nama_kelas, kt.nama_pelanggaran, kt.point
             FROM pelanggaran p
             JOIN siswa s ON s.id_siswa = p.id_siswa
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             WHERE p.id_pelanggaran = ? AND p.id_guru = ?'
        );
        $stmt->bind_param('ii', $id, $id_guru);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updatePelanggaranGuru($id, $id_guru, $id_kategori, $tanggal, $keterangan) {
        $stmt = $this->conn->prepare(
            'UPDATE pelanggaran
             SET id_kategori = ?, tanggal = ?, keterangan = ?
             WHERE id_pelanggaran = ? AND id_guru = ?'
        );
        $stmt->bind_param('issii', $id_kategori, $tanggal, $keterangan, $id, $id_guru);
        return $stmt->execute();
    }
}
