<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']),
    ]);
    session_start();
}

require_once __DIR__ . '/../app/config/Auth.php';
require_once __DIR__ . '/../app/config/Helpers.php';

$action = $_GET['action'] ?? '';

$pengguna = $_SESSION['user'] ?? null;

if ($pengguna !== null) {
    $role = is_array($pengguna) ? ($pengguna['role'] ?? null) : null;
    $lengkap = in_array($role, ['admin', 'guru', 'siswa'], true)
        && ($role !== 'guru' || !empty($pengguna['id_guru']))
        && ($role !== 'siswa' || !empty($pengguna['id_siswa']));

    if (!$lengkap) {
        logout_user();
        redirect('index.php?action=login');
    }
}

$adminPages = [
    'admin_siswa' => ['AdminSiswaController', 'index'],
    'admin_siswa_form' => ['AdminSiswaController', 'form'],
    'admin_siswa_simpan' => ['AdminSiswaController', 'simpan'],
    'admin_siswa_hapus' => ['AdminSiswaController', 'hapus'],
    'admin_siswa_template' => ['AdminSiswaController', 'template'],
    'admin_siswa_import' => ['AdminSiswaController', 'import'],
    'admin_guru' => ['AdminGuruController', 'index'],
    'admin_guru_form' => ['AdminGuruController', 'form'],
    'admin_guru_simpan' => ['AdminGuruController', 'simpan'],
    'admin_guru_hapus' => ['AdminGuruController', 'hapus'],
    'admin_guru_template' => ['AdminGuruController', 'template'],
    'admin_guru_import' => ['AdminGuruController', 'import'],
    'admin_kelas' => ['AdminKelasController', 'index'],
    'admin_kelas_form' => ['AdminKelasController', 'form'],
    'admin_kelas_simpan' => ['AdminKelasController', 'simpan'],
    'admin_kelas_hapus' => ['AdminKelasController', 'hapus'],
    'admin_kelas_template' => ['AdminKelasController', 'template'],
    'admin_kelas_import' => ['AdminKelasController', 'import'],
    'admin_kategori' => ['AdminKategoriController', 'index'],
    'admin_kategori_form' => ['AdminKategoriController', 'form'],
    'admin_kategori_simpan' => ['AdminKategoriController', 'simpan'],
    'admin_kategori_hapus' => ['AdminKategoriController', 'hapus'],
    'admin_pelanggaran' => ['AdminPelanggaranController', 'index'],
    'admin_pelanggaran_form' => ['AdminPelanggaranController', 'form'],
    'admin_pelanggaran_simpan' => ['AdminPelanggaranController', 'simpan'],
    'admin_pelanggaran_hapus' => ['AdminPelanggaranController', 'hapus'],
    'admin_cetak' => ['AdminPelanggaranController', 'cetak'],
    'admin_cetak_riwayat' => ['AdminPelanggaranController', 'cetakRiwayat'],
    'admin_cetak_panggilan' => ['AdminPelanggaranController', 'cetakPanggilan'],
];

$guruPages = [
    'guru_pelanggaran' => ['GuruController', 'pelanggaran'],
    'guru_cari_siswa' => ['GuruController', 'cariSiswa'],
    'guru_pelanggaran_simpan' => ['GuruController', 'simpan'],
    'guru_pelanggaran_edit' => ['GuruController', 'edit'],
    'guru_pelanggaran_update' => ['GuruController', 'update'],
    'guru_riwayat' => ['GuruController', 'riwayat'],
    'guru_cetak_panggilan' => ['GuruController', 'cetakPanggilan'],
];

$siswaPages = [
    'siswa_riwayat' => ['SiswaController', 'riwayat'],
];

if (isset($adminPages[$action])) {
    [$controller, $method] = $adminPages[$action];
    require_once __DIR__ . '/../app/controllers/' . $controller . '.php';
    (new $controller())->$method();
    exit();
}

if (isset($guruPages[$action])) {
    [$controller, $method] = $guruPages[$action];
    require_once __DIR__ . '/../app/controllers/' . $controller . '.php';
    (new $controller())->$method();
    exit();
}

if (isset($siswaPages[$action])) {
    [$controller, $method] = $siswaPages[$action];
    require_once __DIR__ . '/../app/controllers/' . $controller . '.php';
    (new $controller())->$method();
    exit();
}

switch ($action) {
    case 'login':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController())->login();
        break;

    case 'logout':
        require_once __DIR__ . '/../app/controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    case 'admin':
        require_once __DIR__ . '/../app/controllers/AdminController.php';
        (new AdminController())->index();
        break;

    case 'guru':
        require_once __DIR__ . '/../app/controllers/GuruController.php';
        (new GuruController())->index();
        break;

    case 'siswa':
        require_once __DIR__ . '/../app/controllers/SiswaController.php';
        (new SiswaController())->index();
        break;

    default:
        if (Auth::role() !== null) {
            redirect('index.php?action=' . Auth::dashboardAction());
        }

        redirect('index.php?action=login');
}
