<?php

class Database
{
    private string $host = 'localhost';
    private string $user = 'root';
    private string $pass = '';
    private string $db_name = 'db_pelanggaran';
    public ?mysqli $conn = null;

    public function getConnection(): ?mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->db_name);
            $this->conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            exit('Koneksi database gagal. Periksa konfigurasi di app/config/Database.php.');
        }

        return $this->conn;
    }
}
