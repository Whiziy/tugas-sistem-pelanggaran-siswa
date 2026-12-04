<?php

require_once __DIR__ . '/../config/Database.php';

class User
{
    private mysqli $conn;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function findByUsername(string $username): ?array
    {
        $stmt = $this->conn->prepare(
            'SELECT u.id_user, u.username, u.password, u.role,
                    COALESCE(g.nama, s.nama, u.username) AS nama_lengkap,
                    g.id_guru, s.id_siswa, s.id_kelas, kl.nama_kelas
             FROM users u
             LEFT JOIN guru g ON g.id_user = u.id_user
             LEFT JOIN siswa s ON s.id_user = u.id_user
             LEFT JOIN kelas kl ON kl.id_kelas = s.id_kelas
             WHERE u.username = ?
             LIMIT 1'
        );
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $hasil = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $hasil ?: null;
    }
}
