<?php

require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';

class AdminKategoriController {
    private $model;

    public function __construct() {
        cekRole('admin');
        $this->model = new AdminModel();
    }

    public function index() {
        $keyword = trim($_GET['cari'] ?? '');
        $daftarKategori = $this->model->getAllKategori($keyword);

        require_once __DIR__ . '/../views/admin/kategori/index.php';
    }

    public function form() {
        $id = (int) ($_GET['id'] ?? 0);
        $kategori = $id > 0 ? $this->model->getKategoriById($id) : null;

        if ($id > 0 && !$kategori) {
            flash('danger', 'Kategori tidak ditemukan.');
            redirect('index.php?action=admin_kategori');
        }

        require_once __DIR__ . '/../views/admin/kategori/form.php';
    }

    public function simpan() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_kategori');
        }

        $id = (int) ($_POST['id_kategori'] ?? 0);
        $nama_pelanggaran = trim($_POST['nama_pelanggaran'] ?? '');
        $point = (int) ($_POST['point'] ?? 0);

        if ($nama_pelanggaran === '' || $point <= 0) {
            flash('danger', 'Nama pelanggaran dan poin wajib diisi. Poin minimal 1.');
            redirect('index.php?action=admin_kategori_form' . ($id > 0 ? '&id=' . $id : ''));
        }

        try {
            if ($id > 0) {
                $this->model->updateKategori($id, $nama_pelanggaran, $point);
                flash('success', 'Kategori berhasil diperbarui.');
            } else {
                $this->model->tambahKategori($nama_pelanggaran, $point);
                flash('success', 'Kategori baru berhasil ditambahkan.');
            }
        } catch (mysqli_sql_exception $e) {
            flash('danger', 'Gagal menyimpan. Nama pelanggaran mungkin sudah ada.');
            redirect('index.php?action=admin_kategori_form' . ($id > 0 ? '&id=' . $id : ''));
        }

        redirect('index.php?action=admin_kategori');
    }

    public function hapus() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=admin_kategori');
        }

        $id = (int) ($_POST['id_kategori'] ?? 0);
        $berhasil = $this->model->hapusKategori($id);

        if ($berhasil) {
            flash('success', 'Kategori telah dihapus.');
        } else {
            flash('danger', 'Kategori tidak bisa dihapus karena sudah dipakai di catatan pelanggaran.');
        }

        redirect('index.php?action=admin_kategori');
    }
}
