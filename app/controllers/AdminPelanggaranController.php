<?php

require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/../models/PanggilanModel.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';

class AdminPelanggaranController {
    private $model;
    private $panggilanModel;

    public function __construct() {
        cekRole('admin');
        $this->model = new AdminModel();
        $this->panggilanModel = new PanggilanModel();
    }

    public function index() {
        $keyword = trim($_GET['cari'] ?? '');
        $id_kelas = (int) ($_GET['id_kelas'] ?? 0);
        $daftarPelanggaran = $this->model->getAllPelanggaran($keyword, $id_kelas);
        $daftarKelas = $this->model->getAllKelas();

        require_once __DIR__ . '/../views/admin/pelanggaran/index.php';
    }

    public function form() {
        $id = (int) ($_GET['id'] ?? 0);
        $pelanggaran = $id > 0 ? $this->model->getPelanggaranById($id) : null;

        if (!$pelanggaran) {
            flash('danger', 'Catatan pelanggaran tidak ditemukan.');
            redirect('index.php?action=admin_pelanggaran');
        }

        $daftarKategori = $this->model->getAllKategori();

        require_once __DIR__ . '/../views/admin/pelanggaran/form.php';
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_pelanggaran');
        }

        $id = (int) ($_POST['id_pelanggaran'] ?? 0);
        $id_kategori = (int) ($_POST['id_kategori'] ?? 0);
        $tanggal = trim($_POST['tanggal'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');
        $pelanggaran = $this->model->getPelanggaranById($id);

        if (!$pelanggaran || $id_kategori <= 0 || $tanggal === '') {
            flash('danger', 'Kategori dan tanggal wajib diisi.');
            redirect('index.php?action=admin_pelanggaran_form&id=' . $id);
        }

        $this->model->updatePelanggaran($id, $id_kategori, $tanggal, $keterangan);
        $this->panggilanModel->sinkron((int) $pelanggaran['id_siswa']);
        flash('success', 'Catatan pelanggaran berhasil diperbarui.');
        redirect('index.php?action=admin_pelanggaran');
    }

    public function hapus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_pelanggaran');
        }

        $id = (int) ($_POST['id_pelanggaran'] ?? 0);
        $pelanggaran = $this->model->getPelanggaranById($id);
        $this->model->hapusPelanggaran($id);

        if ($pelanggaran) {
            $this->panggilanModel->sinkron((int) $pelanggaran['id_siswa']);
        }

        flash('success', 'Catatan pelanggaran telah dihapus.');
        redirect('index.php?action=admin_pelanggaran');
    }

    public function cetak() {
        $id_kelas = (int) ($_GET['id_kelas'] ?? 0);
        $rekapKelas = $this->model->rekapPerKelas();
        $rekapSiswa = $this->model->rekapSiswa($id_kelas);
        $semuaKelas = $this->model->getAllKelas();
        $nama_kelas = 'Semua Kelas';

        foreach ($semuaKelas as $kelas) {
            if ((int) $kelas['id_kelas'] === $id_kelas) {
                $nama_kelas = $kelas['nama_kelas'];
            }
        }

        require_once __DIR__ . '/../views/admin/pelanggaran/cetak.php';
    }

    public function cetakRiwayat() {
        $keyword = trim($_GET['cari'] ?? '');
        $id_kelas = (int) ($_GET['id_kelas'] ?? 0);
        $daftarPelanggaran = $this->model->getAllPelanggaran($keyword, $id_kelas);
        $semuaKelas = $this->model->getAllKelas();
        $nama_kelas = 'Semua Kelas';
        $judul_siswa = $keyword !== '' ? $keyword : null;

        foreach ($semuaKelas as $kelas) {
            if ((int) $kelas['id_kelas'] === $id_kelas) {
                $nama_kelas = $kelas['nama_kelas'];
            }
        }

        require_once __DIR__ . '/../views/admin/pelanggaran/cetak_riwayat.php';
    }

    public function cetakPanggilan() {
        $idSiswa = (int) ($_GET['id'] ?? 0);
        $panggilan = $this->panggilanModel->detail($idSiswa);

        if (!$panggilan) {
            flash('danger', 'Surat panggilan tidak ditemukan.');
            redirect('index.php?action=admin');
        }

        require_once __DIR__ . '/../views/panggilan/cetak.php';
    }
}
