<?php

require_once __DIR__ . '/../config/Database.php';

class AdminModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function countSiswa() {
        return (int) $this->conn->query('SELECT COUNT(*) FROM siswa')->fetch_row()[0];
    }

    public function countGuru() {
        return (int) $this->conn->query('SELECT COUNT(*) FROM guru')->fetch_row()[0];
    }

    public function countKelas() {
        return (int) $this->conn->query('SELECT COUNT(*) FROM kelas')->fetch_row()[0];
    }

    public function countKategori() {
        return (int) $this->conn->query('SELECT COUNT(*) FROM kategori_pelanggaran')->fetch_row()[0];
    }

    public function countPelanggaran() {
        return (int) $this->conn->query('SELECT COUNT(*) FROM pelanggaran')->fetch_row()[0];
    }

    public function pelanggaranTerbaru($limit = 5) {
        $limit = max(1, (int) $limit);
        $query = "SELECT p.tanggal, s.nama AS nama_siswa, kl.nama_kelas,
                         kt.nama_pelanggaran, kt.point, g.nama AS nama_guru
                  FROM pelanggaran p
                  JOIN siswa s ON s.id_siswa = p.id_siswa
                  JOIN kelas kl ON kl.id_kelas = s.id_kelas
                  JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
                  JOIN guru g ON g.id_guru = p.id_guru
                  ORDER BY p.tanggal DESC, p.id_pelanggaran DESC
                  LIMIT {$limit}";
        return $this->conn->query($query)->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllSiswa($keyword = '') {
        $cari = '%' . $keyword . '%';
        $query = "SELECT s.*, kl.nama_kelas, u.username
                  FROM siswa s
                  JOIN kelas kl ON kl.id_kelas = s.id_kelas
                  JOIN users u ON u.id_user = s.id_user
                  WHERE s.nama LIKE ? OR s.nis LIKE ? OR kl.nama_kelas LIKE ?
                  ORDER BY s.nama ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('sss', $cari, $cari, $cari);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getSiswaById($id) {
        $stmt = $this->conn->prepare(
            "SELECT s.*, kl.nama_kelas, u.username
             FROM siswa s
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             JOIN users u ON u.id_user = s.id_user
             WHERE s.id_siswa = ?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahSiswa($nama, $nis, $id_kelas, $username, $password) {
        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO users (username, password, role) VALUES (?, ?, 'siswa')"
            );
            $stmt->bind_param('ss', $username, $password);
            $stmt->execute();
            $id_user = $this->conn->insert_id;

            $stmt = $this->conn->prepare(
                'INSERT INTO siswa (nama, nis, id_kelas, id_user) VALUES (?, ?, ?, ?)'
            );
            $stmt->bind_param('ssii', $nama, $nis, $id_kelas, $id_user);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function updateSiswa($id, $nama, $nis, $id_kelas, $username, $password = '') {
        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare('SELECT id_user FROM siswa WHERE id_siswa = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $siswa = $stmt->get_result()->fetch_assoc();

            if (!$siswa) {
                $this->conn->rollback();
                return false;
            }

            $id_user = (int) $siswa['id_user'];

            $stmt = $this->conn->prepare('UPDATE users SET username = ? WHERE id_user = ?');
            $stmt->bind_param('si', $username, $id_user);
            $stmt->execute();

            if ($password !== '') {
                $stmt = $this->conn->prepare('UPDATE users SET password = ? WHERE id_user = ?');
                $stmt->bind_param('si', $password, $id_user);
                $stmt->execute();
            }

            $stmt = $this->conn->prepare(
                'UPDATE siswa SET nama = ?, nis = ?, id_kelas = ? WHERE id_siswa = ?'
            );
            $stmt->bind_param('ssii', $nama, $nis, $id_kelas, $id);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function hapusSiswa($id) {
        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare('SELECT id_user FROM siswa WHERE id_siswa = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $siswa = $stmt->get_result()->fetch_assoc();

            if (!$siswa) {
                $this->conn->rollback();
                return false;
            }

            $stmt = $this->conn->prepare('DELETE FROM pelanggaran WHERE id_siswa = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();

            $stmt = $this->conn->prepare('DELETE FROM siswa WHERE id_siswa = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();

            $stmt = $this->conn->prepare('DELETE FROM users WHERE id_user = ?');
            $id_user = (int) $siswa['id_user'];
            $stmt->bind_param('i', $id_user);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function getAllGuru($keyword = '') {
        $cari = '%' . $keyword . '%';
        $query = "SELECT g.*, u.username
                  FROM guru g
                  JOIN users u ON u.id_user = g.id_user
                  WHERE g.nama LIKE ? OR u.username LIKE ?
                  ORDER BY g.nama ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ss', $cari, $cari);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getGuruById($id) {
        $stmt = $this->conn->prepare(
            'SELECT g.*, u.username
             FROM guru g
             JOIN users u ON u.id_user = g.id_user
             WHERE g.id_guru = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahGuru($nama, $username, $password) {
        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO users (username, password, role) VALUES (?, ?, 'guru')"
            );
            $stmt->bind_param('ss', $username, $password);
            $stmt->execute();
            $id_user = $this->conn->insert_id;

            $stmt = $this->conn->prepare('INSERT INTO guru (nama, id_user) VALUES (?, ?)');
            $stmt->bind_param('si', $nama, $id_user);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function updateGuru($id, $nama, $username, $password = '') {
        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare('SELECT id_user FROM guru WHERE id_guru = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $guru = $stmt->get_result()->fetch_assoc();

            if (!$guru) {
                $this->conn->rollback();
                return false;
            }

            $id_user = (int) $guru['id_user'];

            $stmt = $this->conn->prepare('UPDATE users SET username = ? WHERE id_user = ?');
            $stmt->bind_param('si', $username, $id_user);
            $stmt->execute();

            if ($password !== '') {
                $stmt = $this->conn->prepare('UPDATE users SET password = ? WHERE id_user = ?');
                $stmt->bind_param('si', $password, $id_user);
                $stmt->execute();
            }

            $stmt = $this->conn->prepare('UPDATE guru SET nama = ? WHERE id_guru = ?');
            $stmt->bind_param('si', $nama, $id);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function hapusGuru($id) {
        $stmt = $this->conn->prepare('SELECT COUNT(*) FROM pelanggaran WHERE id_guru = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $jumlah = (int) $stmt->get_result()->fetch_row()[0];

        if ($jumlah > 0) {
            return false;
        }

        $this->conn->begin_transaction();

        try {
            $stmt = $this->conn->prepare('SELECT id_user FROM guru WHERE id_guru = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $guru = $stmt->get_result()->fetch_assoc();

            if (!$guru) {
                $this->conn->rollback();
                return false;
            }

            $stmt = $this->conn->prepare('DELETE FROM guru WHERE id_guru = ?');
            $stmt->bind_param('i', $id);
            $stmt->execute();

            $stmt = $this->conn->prepare('DELETE FROM users WHERE id_user = ?');
            $id_user = (int) $guru['id_user'];
            $stmt->bind_param('i', $id_user);
            $stmt->execute();

            $this->conn->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function getAllKelas() {
        return $this->conn->query(
            'SELECT kl.*, COUNT(s.id_siswa) AS jumlah_siswa
             FROM kelas kl
             LEFT JOIN siswa s ON s.id_kelas = kl.id_kelas
             GROUP BY kl.id_kelas, kl.nama_kelas
             ORDER BY kl.nama_kelas ASC'
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function getKelasById($id) {
        $stmt = $this->conn->prepare('SELECT * FROM kelas WHERE id_kelas = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getKelasByNama($nama_kelas) {
        $stmt = $this->conn->prepare('SELECT * FROM kelas WHERE nama_kelas = ?');
        $stmt->bind_param('s', $nama_kelas);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahKelas($nama_kelas) {
        $stmt = $this->conn->prepare('INSERT INTO kelas (nama_kelas) VALUES (?)');
        $stmt->bind_param('s', $nama_kelas);
        return $stmt->execute();
    }

    public function updateKelas($id, $nama_kelas) {
        $stmt = $this->conn->prepare('UPDATE kelas SET nama_kelas = ? WHERE id_kelas = ?');
        $stmt->bind_param('si', $nama_kelas, $id);
        return $stmt->execute();
    }

    public function hapusKelas($id) {
        $stmt = $this->conn->prepare('SELECT COUNT(*) FROM siswa WHERE id_kelas = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $jumlah = (int) $stmt->get_result()->fetch_row()[0];

        if ($jumlah > 0) {
            return false;
        }

        $stmt = $this->conn->prepare('DELETE FROM kelas WHERE id_kelas = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function getAllKategori($keyword = '') {
        $cari = '%' . $keyword . '%';
        $stmt = $this->conn->prepare(
            'SELECT * FROM kategori_pelanggaran
             WHERE nama_pelanggaran LIKE ?
             ORDER BY nama_pelanggaran ASC'
        );
        $stmt->bind_param('s', $cari);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getKategoriById($id) {
        $stmt = $this->conn->prepare('SELECT * FROM kategori_pelanggaran WHERE id_kategori = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function tambahKategori($nama_pelanggaran, $point) {
        $stmt = $this->conn->prepare(
            'INSERT INTO kategori_pelanggaran (nama_pelanggaran, point) VALUES (?, ?)'
        );
        $stmt->bind_param('si', $nama_pelanggaran, $point);
        return $stmt->execute();
    }

    public function updateKategori($id, $nama_pelanggaran, $point) {
        $stmt = $this->conn->prepare(
            'UPDATE kategori_pelanggaran SET nama_pelanggaran = ?, point = ? WHERE id_kategori = ?'
        );
        $stmt->bind_param('sii', $nama_pelanggaran, $point, $id);
        return $stmt->execute();
    }

    public function hapusKategori($id) {
        $stmt = $this->conn->prepare('SELECT COUNT(*) FROM pelanggaran WHERE id_kategori = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $jumlah = (int) $stmt->get_result()->fetch_row()[0];

        if ($jumlah > 0) {
            return false;
        }

        $stmt = $this->conn->prepare('DELETE FROM kategori_pelanggaran WHERE id_kategori = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function getAllPelanggaran($keyword = '', $id_kelas = 0) {
        $cari = '%' . $keyword . '%';
        $query = "SELECT p.*, s.nama AS nama_siswa, s.nis, kl.nama_kelas,
                         kt.nama_pelanggaran, kt.point, g.nama AS nama_guru
                  FROM pelanggaran p
                  JOIN siswa s ON s.id_siswa = p.id_siswa
                  JOIN kelas kl ON kl.id_kelas = s.id_kelas
                  JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
                  JOIN guru g ON g.id_guru = p.id_guru
                  WHERE (s.nama LIKE ? OR s.nis LIKE ?)
                    AND (? = 0 OR s.id_kelas = ?)
                  ORDER BY p.tanggal DESC, p.id_pelanggaran DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ssii', $cari, $cari, $id_kelas, $id_kelas);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getPelanggaranById($id) {
        $stmt = $this->conn->prepare(
            'SELECT p.*, s.nama AS nama_siswa, kl.nama_kelas, kt.nama_pelanggaran, kt.point
             FROM pelanggaran p
             JOIN siswa s ON s.id_siswa = p.id_siswa
             JOIN kelas kl ON kl.id_kelas = s.id_kelas
             JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             WHERE p.id_pelanggaran = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function updatePelanggaran($id, $id_kategori, $tanggal, $keterangan) {
        $stmt = $this->conn->prepare(
            'UPDATE pelanggaran SET id_kategori = ?, tanggal = ?, keterangan = ? WHERE id_pelanggaran = ?'
        );
        $stmt->bind_param('issi', $id_kategori, $tanggal, $keterangan, $id);
        return $stmt->execute();
    }

    public function hapusPelanggaran($id) {
        $stmt = $this->conn->prepare('DELETE FROM pelanggaran WHERE id_pelanggaran = ?');
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function rekapPerKelas() {
        return $this->conn->query(
            "SELECT kl.nama_kelas, COUNT(p.id_pelanggaran) AS total_kasus,
                    COALESCE(SUM(kt.point), 0) AS total_poin
             FROM kelas kl
             LEFT JOIN siswa s ON s.id_kelas = kl.id_kelas
             LEFT JOIN pelanggaran p ON p.id_siswa = s.id_siswa
             LEFT JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
             GROUP BY kl.id_kelas, kl.nama_kelas
             ORDER BY total_poin DESC, kl.nama_kelas ASC"
        )->fetch_all(MYSQLI_ASSOC);
    }

    public function rekapSiswa($id_kelas = 0) {
        $query = "SELECT s.nama, s.nis, kl.nama_kelas,
                         COUNT(p.id_pelanggaran) AS total_kasus,
                         COALESCE(SUM(kt.point), 0) AS total_poin
                  FROM siswa s
                  JOIN kelas kl ON kl.id_kelas = s.id_kelas
                  LEFT JOIN pelanggaran p ON p.id_siswa = s.id_siswa
                  LEFT JOIN kategori_pelanggaran kt ON kt.id_kategori = p.id_kategori
                  WHERE (? = 0 OR s.id_kelas = ?)
                  GROUP BY s.id_siswa, s.nama, s.nis, kl.nama_kelas
                  ORDER BY total_poin DESC, s.nama ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param('ii', $id_kelas, $id_kelas);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
