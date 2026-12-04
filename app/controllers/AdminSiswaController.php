<?php

require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';
require_once __DIR__ . '/../config/Excel.php';

class AdminSiswaController {
    private $model;

    public function __construct() {
        cekRole('admin');
        $this->model = new AdminModel();
    }

    public function index() {
        $keyword = trim($_GET['cari'] ?? '');
        $daftarSiswa = $this->model->getAllSiswa($keyword);
        $daftarKelas = $this->model->getAllKelas();

        require_once __DIR__ . '/../views/admin/siswa/index.php';
    }

    public function form() {
        $id = (int) ($_GET['id'] ?? 0);
        $siswa = $id > 0 ? $this->model->getSiswaById($id) : null;

        if ($id > 0 && !$siswa) {
            flash('danger', 'Data siswa tidak ditemukan.');
            redirect('index.php?action=admin_siswa');
        }

        $daftarKelas = $this->model->getAllKelas();

        require_once __DIR__ . '/../views/admin/siswa/form.php';
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_siswa');
        }

        $id = (int) ($_POST['id_siswa'] ?? 0);
        $nama = trim($_POST['nama'] ?? '');
        $nis = trim($_POST['nis'] ?? '');
        $id_kelas = (int) ($_POST['id_kelas'] ?? 0);
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($nama === '' || $nis === '' || $id_kelas <= 0 || $username === '') {
            flash('danger', 'Nama, NIS, kelas, dan username wajib diisi.');
            redirect('index.php?action=admin_siswa_form' . ($id > 0 ? '&id=' . $id : ''));
        }

        if ($id === 0 && $password === '') {
            flash('danger', 'Password wajib diisi untuk akun baru.');
            redirect('index.php?action=admin_siswa_form');
        }

        try {
            if ($id > 0) {
                $this->model->updateSiswa($id, $nama, $nis, $id_kelas, $username, $password);
                flash('success', 'Data siswa berhasil diperbarui.');
            } else {
                $this->model->tambahSiswa($nama, $nis, $id_kelas, $username, $password);
                flash('success', 'Siswa baru berhasil ditambahkan.');
            }
        } catch (mysqli_sql_exception $e) {
            flash('danger', 'Gagal menyimpan. NIS atau username mungkin sudah dipakai.');
            redirect('index.php?action=admin_siswa_form' . ($id > 0 ? '&id=' . $id : ''));
        }

        redirect('index.php?action=admin_siswa');
    }

    public function hapus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_siswa');
        }

        $id = (int) ($_POST['id_siswa'] ?? 0);
        $this->model->hapusSiswa($id);

        flash('success', 'Siswa beserta riwayat pelanggarannya telah dihapus.');
        redirect('index.php?action=admin_siswa');
    }

    public function template() {
        $namaKelas = array_map(
            fn ($kelas) => $kelas['nama_kelas'],
            $this->model->getAllKelas()
        );

        Excel::unduh('template-import-siswa.xlsx', [
            [
                'name' => 'Data Siswa',
                'headers' => ['Nama', 'NIS', 'Kelas', 'Username', 'Password'],
                'rows' => [],
            ],
            [
                'name' => 'Petunjuk',
                'headers' => ['Kolom', 'Keterangan'],
                'rows' => [
                    ['Nama', 'Nama lengkap siswa.'],
                    ['NIS', 'Nomor induk siswa, harus unik.'],
                    ['Kelas', 'Nama kelas persis seperti daftar di bawah.'],
                    ['Username', 'Username login, harus unik.'],
                    ['Password', 'Kosongkan untuk memakai siswa123.'],
                    [],
                    ['Kelas tersedia', implode(', ', $namaKelas)],
                ],
            ],
        ]);
    }

    public function import() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_siswa');
        }

        $pesanError = validasi_file_excel($_FILES['file_excel'] ?? null);

        if ($pesanError !== null) {
            flash('danger', $pesanError);
            redirect('index.php?action=admin_siswa');
        }

        try {
            $baris = Excel::baca($_FILES['file_excel']['tmp_name']);
        } catch (Throwable $e) {
            flash('danger', 'Gagal membaca file Excel: ' . $e->getMessage());
            redirect('index.php?action=admin_siswa');
        }

        if ($baris === [] || strtolower(trim((string) ($baris[0][0] ?? ''))) !== 'nama') {
            flash('danger', 'Format file tidak sesuai template. Unduh template terbaru.');
            redirect('index.php?action=admin_siswa');
        }

        array_shift($baris);

        if ($baris === []) {
            flash('warning', 'Tidak ada data siswa untuk diimpor.');
            redirect('index.php?action=admin_siswa');
        }

        if (count($baris) > 500) {
            flash('danger', 'Maksimal 500 baris data per impor.');
            redirect('index.php?action=admin_siswa');
        }

        $kelas = [];

        foreach ($this->model->getAllKelas() as $item) {
            $kelas[strtolower(trim($item['nama_kelas']))] = (int) $item['id_kelas'];
        }

        $berhasil = 0;
        $gagal = [];
        $nomor = 1;

        foreach ($baris as $row) {
            $nomor++;
            $row = array_pad(array_values($row), 5, '');
            $nama = trim((string) $row[0]);
            $nis = trim((string) $row[1]);
            $namaKelas = trim((string) $row[2]);
            $username = trim((string) $row[3]);
            $password = trim((string) $row[4]);

            if ($nama === '' && $nis === '' && $username === '') {
                continue;
            }

            if ($nama === '' || $nis === '' || $username === '' || $namaKelas === '') {
                $gagal[] = 'baris ' . $nomor . ' belum lengkap';
                continue;
            }

            if (!isset($kelas[strtolower($namaKelas)])) {
                $gagal[] = 'baris ' . $nomor . ' kelas "' . $namaKelas . '" tidak ditemukan';
                continue;
            }

            try {
                $this->model->tambahSiswa(
                    $nama,
                    $nis,
                    $kelas[strtolower($namaKelas)],
                    $username,
                    $password !== '' ? $password : 'siswa123'
                );
                $berhasil++;
            } catch (mysqli_sql_exception $e) {
                $gagal[] = 'baris ' . $nomor . ' NIS atau username sudah dipakai';
            }
        }

        $pesan = $berhasil . ' siswa berhasil diimpor.';

        if ($gagal !== []) {
            $pesan .= ' ' . count($gagal) . ' baris dilewati: ' . implode('; ', array_slice($gagal, 0, 3));
            $pesan .= count($gagal) > 3 ? '; dan lainnya.' : '.';
            flash('warning', $pesan);
        } else {
            flash('success', $pesan);
        }

        redirect('index.php?action=admin_siswa');
    }
}
