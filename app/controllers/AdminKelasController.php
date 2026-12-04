<?php

require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';
require_once __DIR__ . '/../config/Excel.php';

class AdminKelasController {
    private $model;

    public function __construct() {
        cekRole('admin');
        $this->model = new AdminModel();
    }

    public function index() {
        $daftarKelas = $this->model->getAllKelas();

        require_once __DIR__ . '/../views/admin/kelas/index.php';
    }

    public function form() {
        $id = (int) ($_GET['id'] ?? 0);
        $kelas = $id > 0 ? $this->model->getKelasById($id) : null;

        if ($id > 0 && !$kelas) {
            flash('danger', 'Data kelas tidak ditemukan.');
            redirect('index.php?action=admin_kelas');
        }

        require_once __DIR__ . '/../views/admin/kelas/form.php';
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_kelas');
        }

        $id = (int) ($_POST['id_kelas'] ?? 0);
        $nama_kelas = trim($_POST['nama_kelas'] ?? '');

        if ($nama_kelas === '') {
            flash('danger', 'Nama kelas wajib diisi.');
            redirect('index.php?action=admin_kelas_form' . ($id > 0 ? '&id=' . $id : ''));
        }

        try {
            if ($id > 0) {
                $this->model->updateKelas($id, $nama_kelas);
                flash('success', 'Nama kelas berhasil diperbarui.');
            } else {
                $this->model->tambahKelas($nama_kelas);
                flash('success', 'Kelas baru berhasil ditambahkan.');
            }
        } catch (mysqli_sql_exception $e) {
            flash('danger', 'Gagal menyimpan. Nama kelas mungkin sudah ada.');
            redirect('index.php?action=admin_kelas_form' . ($id > 0 ? '&id=' . $id : ''));
        }

        redirect('index.php?action=admin_kelas');
    }

    public function hapus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_kelas');
        }

        $id = (int) ($_POST['id_kelas'] ?? 0);
        $berhasil = $this->model->hapusKelas($id);

        if ($berhasil) {
            flash('success', 'Kelas telah dihapus.');
        } else {
            flash('danger', 'Kelas tidak bisa dihapus karena masih punya siswa.');
        }

        redirect('index.php?action=admin_kelas');
    }

    public function template() {
        Excel::unduh('template-import-kelas.xlsx', [
            [
                'name' => 'Data Kelas',
                'headers' => ['Nama Kelas'],
                'rows' => [],
            ],
            [
                'name' => 'Petunjuk',
                'headers' => ['Kolom', 'Keterangan'],
                'rows' => [
                    ['Nama Kelas', 'Satu nama kelas per baris. Contoh: XI RPL A.'],
                ],
            ],
        ]);
    }

    public function import() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_kelas');
        }

        $pesanError = validasi_file_excel($_FILES['file_excel'] ?? null);

        if ($pesanError !== null) {
            flash('danger', $pesanError);
            redirect('index.php?action=admin_kelas');
        }

        try {
            $baris = Excel::baca($_FILES['file_excel']['tmp_name']);
        } catch (Throwable $e) {
            flash('danger', 'Gagal membaca file Excel: ' . $e->getMessage());
            redirect('index.php?action=admin_kelas');
        }

        $judul = strtolower(trim((string) ($baris[0][0] ?? '')));

        if ($baris === [] || !in_array($judul, ['nama kelas', 'nama'], true)) {
            flash('danger', 'Format file tidak sesuai template. Unduh template terbaru.');
            redirect('index.php?action=admin_kelas');
        }

        array_shift($baris);

        if ($baris === []) {
            flash('warning', 'Tidak ada data kelas untuk diimpor.');
            redirect('index.php?action=admin_kelas');
        }

        if (count($baris) > 500) {
            flash('danger', 'Maksimal 500 baris data per impor.');
            redirect('index.php?action=admin_kelas');
        }

        $berhasil = 0;
        $gagal = [];
        $nomor = 1;

        foreach ($baris as $row) {
            $nomor++;
            $namaKelas = trim((string) ($row[0] ?? ''));

            if ($namaKelas === '') {
                continue;
            }

            try {
                $this->model->tambahKelas($namaKelas);
                $berhasil++;
            } catch (mysqli_sql_exception $e) {
                $gagal[] = 'baris ' . $nomor . ' kelas sudah ada';
            }
        }

        $pesan = $berhasil . ' kelas berhasil diimpor.';

        if ($gagal !== []) {
            $pesan .= ' ' . count($gagal) . ' baris dilewati: ' . implode('; ', array_slice($gagal, 0, 3));
            $pesan .= count($gagal) > 3 ? '; dan lainnya.' : '.';
            flash('warning', $pesan);
        } else {
            flash('success', $pesan);
        }

        redirect('index.php?action=admin_kelas');
    }
}
