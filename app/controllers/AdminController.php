<?php

require_once __DIR__ . '/../models/AdminModel.php';
require_once __DIR__ . '/../models/SiswaModel.php';
require_once __DIR__ . '/../models/PanggilanModel.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';

class AdminController
{
    private AdminModel $adminModel;
    private SiswaModel $siswaModel;
    private PanggilanModel $panggilanModel;

    public function __construct()
    {
        $this->adminModel = new AdminModel();
        $this->siswaModel = new SiswaModel();
        $this->panggilanModel = new PanggilanModel();
    }

    public function index(): void
    {
        cekRole('admin');

        $totalSiswa = $this->adminModel->countSiswa();
        $totalGuru = $this->adminModel->countGuru();
        $totalKelas = $this->adminModel->countKelas();
        $totalKategori = $this->adminModel->countKategori();
        $poinTertinggi = $this->siswaModel->topPoin(5);
        $pelanggaranTerbaru = $this->adminModel->pelanggaranTerbaru(5);
        $panggilan = $this->panggilanModel->daftar();

        require_once __DIR__ . '/../views/admin/index.php';
    }
}
