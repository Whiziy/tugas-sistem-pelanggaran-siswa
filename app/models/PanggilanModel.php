<?php

require_once __DIR__ . '/../config/Database.php';

class PanggilanModel {
    public const BATAS_POIN = 100;

    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function totalPoin($id_siswa) {
        $stmt = $this->conn->prepare(
            'SELECT COALESCE(SUM(kt.point), 0)
             FROM pelanggaran p
             JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             WHERE p.id_siswa = ?'
        );
        $stmt->bind_param('i', $id_siswa);
        $stmt->execute();

        return (int) $stmt->get_result()->fetch_row()[0];
    }

    public function sinkron($id_siswa) {
        $total = $this->totalPoin($id_siswa);

        if ($total < self::BATAS_POIN) {
            $stmt = $this->conn->prepare('DELETE FROM panggilan_orang_tua WHERE id_siswa = ?');
            $stmt->bind_param('i', $id_siswa);
            $stmt->execute();

            return $total;
        }

        $stmt = $this->conn->prepare(
            'INSERT INTO panggilan_orang_tua (id_siswa, total_poin, tanggal)
             VALUES (?, ?, CURDATE())
             ON DUPLICATE KEY UPDATE total_poin = VALUES(total_poin)'
        );
        $stmt->bind_param('ii', $id_siswa, $total);
        $stmt->execute();

        return $total;
    }

    public function daftar() {
        return $this->conn->query(
            'SELECT pg.id_siswa, pg.total_poin, pg.tanggal, s.nama, s.nis, kl.nama_kelas
             FROM panggilan_orang_tua pg
             JOIN siswa s ON s.id_siswa = pg.id_siswa
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             ORDER BY pg.total_poin DESC, s.nama ASC'
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function detail($id_siswa) {
        $stmt = $this->conn->prepare(
            'SELECT pg.id_siswa, pg.total_poin, pg.tanggal, s.nama, s.nis, kl.nama_kelas
             FROM panggilan_orang_tua pg
             JOIN siswa s ON s.id_siswa = pg.id_siswa
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             WHERE pg.id_siswa = ?'
        );
        $stmt->bind_param('i', $id_siswa);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }
}
