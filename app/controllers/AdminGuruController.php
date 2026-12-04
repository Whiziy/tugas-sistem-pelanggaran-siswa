<?php

require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';
require_once __DIR__ . '/../config/Excel.php';

class AdminGuruController {
    private $model;

    public function __construct() {
        cekRole('admin');
        $this->model = new AdminModel();
    }

    public function index() {
        $keyword = trim($_GET['cari'] ?? '');
        $daftarGuru = $this->model->getAllGuru($keyword);

        require_once __DIR__ . '/../views/admin/guru/index.php';
    }

    public function form() {
        $id = (int) ($_GET['id'] ?? 0);
        $guru = $id > 0 ? $this->model->getGuruById($id) : null;

        if ($id > 0 && !$guru) {
            flash('danger', 'Data guru tidak ditemukan.');
            redirect('index.php?action=admin_guru');
        }

        require_once __DIR__ . '/../views/admin/guru/form.php';
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_guru');
        }

        $id = (int) ($_POST['id_guru'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $username === '') {
            flash('danger', 'Nama dan username wajib diisi.');
            redirect('index.php?action=admin_guru_form' . ($id > 0 ? '&id=' . $id : ''));
        }

        if ($id === 0 && $password === '') {
            flash('danger', 'Password wajib diisi untuk akun baru.');
            redirect('index.php?action=admin_guru_form');
        }

        try {
            if ($id > 0) {
                $this->model->updateGuru($id, $nama, $username, $password);
                flash('success', 'Data guru berhasil diperbarui.');
            } else {
                $this->model->tambahGuru($nama, $username, $password);
                flash('success', 'Guru baru berhasil ditambahkan.');
            }
        } catch (mysqli_sql_exception $e) {
            flash('danger', 'Gagal menyimpan. Username mungkin sudah dipakai.');
            redirect('index.php?action=admin_guru_form' . ($id > 0 ? '&id=' . $id : ''));
        }

        redirect('index.php?action=admin_guru');
    }

    public function hapus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_guru');
        }

        $id = (int) ($_POST['id_guru'] ?? 0);
        $berhasil = $this->model->hapusGuru($id);

        if ($berhasil) {
            flash('success', 'Data guru telah dihapus.');
        } else {
            flash('danger', 'Guru tidak bisa dihapus karena masih punya catatan pelanggaran.');
        }

        redirect('index.php?action=admin_guru');
    }

    public function template() {
        Excel::unduh('template-import-guru.xlsx', [
            [
                'name' => 'Data Guru',
                'headers' => ['Nama', 'Username', 'Password'],
                'rows' => [],
            ],
            [
                'name' => 'Petunjuk',
                'headers' => ['Kolom', 'Keterangan'],
                'rows' => [
                    ['Nama', 'Nama lengkap guru.'],
                    ['Username', 'Username login, harus unik.'],
                    ['Password', 'Kosongkan untuk memakai guru123.'],
                ],
            ],
        ]);
    }

    public function import() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_guru');
        }

        $pesanError = validasi_file_excel($_FILES['file_excel'] ?? null);

        if ($pesanError !== null) {
            flash('danger', $pesanError);
            redirect('index.php?action=admin_guru');
        }

        try {
            $baris = Excel::baca($_FILES['file_excel']['tmp_name']);
        } catch (Throwable $e) {
            flash('danger', 'Gagal membaca file Excel: ' . $e->getMessage());
            redirect('index.php?action=admin_guru');
        }

        if ($baris === [] || strtolower(trim((string) ($baris[0][0] ?? ''))) !== 'nama') {
            flash('danger', 'Format file tidak sesuai template. Unduh template terbaru.');
            redirect('index.php?action=admin_guru');
        }

        array_shift($baris);

        if ($baris === []) {
            flash('warning', 'Tidak ada data guru untuk diimpor.');
            redirect('index.php?action=admin_guru');
        }

        if (count($baris) > 500) {
            flash('danger', 'Maksimal 500 baris data per impor.');
            redirect('index.php?action=admin_guru');
        }

        $berhasil = 0;
        $gagal = [];
        $nomor = 1;

        foreach ($baris as $row) {
            $nomor++;
            $row = array_pad(array_values($row), 3, '');
            $nama = trim((string) $row[0]);
            $username = trim((string) $row[1]);
            $password = trim((string) $row[2]);

            if ($nama === '' && $username === '') {
                continue;
            }

            if ($nama === '' || $username === '') {
                $gagal[] = 'baris ' . $nomor . ' belum lengkap';
                continue;
            }

            try {
                $this->model->tambahGuru(
                    $nama,
                    $username,
                    $password !== '' ? $password : 'guru123'
                );
                $berhasil++;
            } catch (mysqli_sql_exception $e) {
                $gagal[] = 'baris ' . $nomor . ' username sudah dipakai';
            }
        }

        $pesan = $berhasil . ' guru berhasil diimpor.';

        if ($gagal !== []) {
            $pesan .= ' ' . count($gagal) . ' baris dilewati: ' . implode('; ', array_slice($gagal, 0, 3));
            $pesan .= count($gagal) > 3 ? '; dan lainnya.' : '.';
            flash('warning', $pesan);
        } else {
            flash('success', $pesan);
        }

        redirect('index.php?action=admin_guru');
    }
}
