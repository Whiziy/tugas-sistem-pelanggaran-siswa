<?php

require_once __DIR__ . '/../models/SiswaModel.php';
require_once __DIR__ . '/../models/PanggilanModel.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';

class SiswaController {
    private $siswaModel;
    private $panggilanModel;

    public function __construct() {
        $this->siswaModel = new SiswaModel();
        $this->panggilanModel = new PanggilanModel();
    }

    public function index() {
        cekRole('siswa');

        $pengguna = Auth::user();
        $idSiswa = $pengguna['id_siswa'] ?? 0;

        if (!$idSiswa) {
            flash('danger', 'Akun siswa ini belum terhubung ke data siswa.');
            redirect('index.php?action=login');
        }

        $totalPoin = $this->siswaModel->totalPoin($idSiswa);
        $jumlahPelanggaran = $this->siswaModel->countPelanggaran($idSiswa);
        $riwayat = $this->siswaModel->riwayat($idSiswa, 10);
        $panggilan = $totalPoin >= PanggilanModel::BATAS_POIN ? $this->panggilanModel->detail($idSiswa) : null;

        require_once __DIR__ . '/../views/siswa/index.php';
    }

    public function riwayat() {
        cekRole('siswa');

        $pengguna = Auth::user();
        $idSiswa = (int) ($pengguna['id_siswa'] ?? 0);

        if (!$idSiswa) {
            redirect('index.php?action=login');
        }

        $totalPoin = $this->siswaModel->totalPoin($idSiswa);
        $riwayat = $this->siswaModel->riwayat($idSiswa, 500);

        require_once __DIR__ . '/../views/siswa/riwayat.php';
    }
}
