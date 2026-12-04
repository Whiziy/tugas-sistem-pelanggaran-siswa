<?php

require_once __DIR__ . '/../models/GuruModel.php';
require_once __DIR__ . '/../models/PanggilanModel.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';

class GuruController {
    private $guruModel;
    private $panggilanModel;

    public function __construct() {
        $this->guruModel = new GuruModel();
        $this->panggilanModel = new PanggilanModel();
    }

    public function index() {
        cekRole('guru');

        $pengguna = Auth::user();
        $idGuru = $pengguna['id_guru'] ?? 0;

        if (!$idGuru) {
            flash('danger', 'Akun guru ini belum terhubung ke data guru.');
            redirect('index.php?action=login');
        }

        $statistik = $this->guruModel->statistik($idGuru);
        $laporan = $this->guruModel->laporan($idGuru, 6);

        require_once __DIR__ . '/../views/guru/index.php';
    }

    public function pelanggaran() {
        cekRole('guru');

        $pengguna = Auth::user();
        $idGuru = $pengguna['id_guru'] ?? 0;
        $keyword = trim($_GET['cari'] ?? '');
        $idKelas = (int) ($_GET['id_kelas'] ?? 0);
        $dipilih = (int) ($_GET['pilih'] ?? 0);
        $hasilCari = $keyword !== '' ? $this->guruModel->searchSiswa($keyword, $idKelas) : [];
        $daftarKategori = $this->guruModel->getAllKategori();
        $daftarKelas = $this->guruModel->getAllKelas();

        require_once __DIR__ . '/../views/guru/pelanggaran.php';
    }

    public function cariSiswa() {
        cekRole('guru');

        $keyword = trim($_GET['cari'] ?? '');
        $idKelas = (int) ($_GET['id_kelas'] ?? 0);
        $hasil = $keyword !== '' ? $this->guruModel->searchSiswa($keyword, $idKelas) : [];

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($hasil);
        exit;
    }

    public function simpan() {
        cekRole('guru');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=guru_pelanggaran');
        }

        $pengguna = Auth::user();
        $idGuru = (int) ($pengguna['id_guru'] ?? 0);
        $idSiswa = (int) ($_POST['id_siswa'] ?? 0);
        $idKategori = (int) ($_POST['id_kategori'] ?? 0);
        $tanggal = trim($_POST['tanggal'] ?? date('Y-m-d'));
        $keterangan = trim($_POST['keterangan'] ?? '');

        if (!$idGuru || $idSiswa <= 0 || $idKategori <= 0 || $tanggal === '') {
            flash('danger', 'Siswa, kategori, dan tanggal wajib dipilih.');
            redirect('index.php?action=guru_pelanggaran');
        }

        $this->guruModel->tambahPelanggaran($idSiswa, $idKategori, $idGuru, $tanggal, $keterangan);
        $totalPoin = $this->panggilanModel->sinkron($idSiswa);

        if ($totalPoin >= PanggilanModel::BATAS_POIN) {
            flash('warning', 'Pelanggaran berhasil dicatat. Total poin siswa ' . $totalPoin . ', orang tua perlu dipanggil.');
        } else {
            flash('success', 'Pelanggaran berhasil dicatat.');
        }

        redirect('index.php?action=guru_riwayat');
    }

    public function edit() {
        cekRole('guru');

        $pengguna = Auth::user();
        $idGuru = (int) ($pengguna['id_guru'] ?? 0);
        $id = (int) ($_GET['id'] ?? 0);
        $pelanggaran = $this->guruModel->getPelanggaranGuru($id, $idGuru);

        if (!$pelanggaran) {
            flash('danger', 'Catatan pelanggaran tidak ditemukan atau bukan laporan Anda.');
            redirect('index.php?action=guru_riwayat');
        }

        $daftarKategori = $this->guruModel->getAllKategori();

        require_once __DIR__ . '/../views/guru/edit_pelanggaran.php';
    }

    public function update() {
        cekRole('guru');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=guru_riwayat');
        }

        $pengguna = Auth::user();
        $idGuru = (int) ($pengguna['id_guru'] ?? 0);
        $id = (int) ($_POST['id_pelanggaran'] ?? 0);
        $idKategori = (int) ($_POST['id_kategori'] ?? 0);
        $tanggal = trim($_POST['tanggal'] ?? '');
        $keterangan = trim($_POST['keterangan'] ?? '');
        $pelanggaran = $this->guruModel->getPelanggaranGuru($id, $idGuru);

        if (!$pelanggaran) {
            flash('danger', 'Catatan pelanggaran tidak ditemukan atau bukan laporan Anda.');
            redirect('index.php?action=guru_riwayat');
        }

        if ($idKategori <= 0 || $tanggal === '') {
            flash('danger', 'Kategori dan tanggal wajib diisi.');
            redirect('index.php?action=guru_pelanggaran_edit&id=' . $id);
        }

        $this->guruModel->updatePelanggaranGuru($id, $idGuru, $idKategori, $tanggal, $keterangan);
        $totalPoin = $this->panggilanModel->sinkron((int) $pelanggaran['id_siswa']);

        if ($totalPoin >= PanggilanModel::BATAS_POIN) {
            flash('warning', 'Catatan pelanggaran berhasil diperbarui. Total poin siswa ' . $totalPoin . ', orang tua perlu dipanggil.');
        } else {
            flash('success', 'Catatan pelanggaran berhasil diperbarui.');
        }

        redirect('index.php?action=guru_riwayat');
    }

    public function riwayat() {
        cekRole('guru');

        $pengguna = Auth::user();
        $idGuru = (int) ($pengguna['id_guru'] ?? 0);
        $riwayat = $this->guruModel->riwayatLengkap($idGuru);
        $panggilan = $this->panggilanModel->daftar();

        require_once __DIR__ . '/../views/guru/riwayat.php';
    }

    public function cetakPanggilan() {
        cekRole('guru');

        $idSiswa = (int) ($_GET['id'] ?? 0);
        $panggilan = $this->panggilanModel->detail($idSiswa);

        if (!$panggilan) {
            flash('danger', 'Surat panggilan tidak ditemukan.');
            redirect('index.php?action=guru_riwayat');
        }

        require_once __DIR__ . '/../views/panggilan/cetak.php';
    }
}
