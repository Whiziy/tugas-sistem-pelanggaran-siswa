<?php

require_once __DIR__ . '/../config/Database.php';

class SiswaModel
{
    private mysqli $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function countAll(): int
    {
        return (int) $this->conn->query('SELECT COUNT(*) FROM siswa')->fetch_row()[0];
    }

    public function topPoin(int $limit = 5): array
    {
        $limit = max(1, $limit);

        return $this->conn->query(
            "SELECT s.nama, kl.nama_kelas, COALESCE(SUM(kt.point), 0) AS total_poin
             FROM siswa s
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             LEFT JOIN pelanggaran p ON p.id_siswa = s.id_siswa
             LEFT JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             GROUP BY s.id_siswa, s.nama, kl.nama_kelas
             ORDER BY total_poin DESC, s.nama ASC
             LIMIT {$limit}"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function totalPoin(int $id_siswa): int
    {
        $stmt = $this->conn->prepare(
            'SELECT COALESCE(SUM(kt.point), 0)
             FROM pelanggaran p
             JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             WHERE p.id_siswa = ?'
        );
        $stmt->bind_param('i', $id_siswa);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_row()[0];
        $stmt->close();

        return $total;
    }

    public function countPelanggaran(int $id_siswa): int
    {
        $stmt = $this->conn->prepare('SELECT COUNT(*) FROM pelanggaran WHERE id_siswa = ?');
        $stmt->bind_param('i', $id_siswa);
        $stmt->execute();
        $total = (int) $stmt->get_result()->fetch_row()[0];
        $stmt->close();

        return $total;
    }

    public function riwayat(int $id_siswa, int $limit = 10): array
    {
        $limit = max(1, $limit);

        $stmt = $this->conn->prepare(
            "SELECT p.tanggal, p.keterangan, kt.nama_pelanggaran, kt.point, g.nama AS nama_guru
             FROM pelanggaran p
             JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             JOIN guru g ON g.id_guru = p.id_guru
             WHERE p.id_siswa = ?
             ORDER BY p.tanggal DESC, p.id_pelanggaran DESC
             LIMIT {$limit}"
        );
        $stmt->bind_param('i', $id_siswa);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $hasil;
    }
}
