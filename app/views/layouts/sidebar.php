<?php

require_once __DIR__ . '/../../config/Auth.php';

$action = $_GET['action'] ?? '';
$role = Auth::role();
$dashboardAction = Auth::dashboardAction();
?>

<link rel="stylesheet" href="css/sidebar.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<div class="sidebar">
    <h4>MENU UTAMA</h4>

    <a href="index.php?action=<?= e($dashboardAction) ?>" class="<?= $action === $dashboardAction ? 'active' : '' ?>">
        <i class="bi bi-speedometer2"></i>
        Dashboard
    </a>

    <?php if ($role === 'admin'): ?>
        <a href="index.php?action=admin_siswa" class="<?= str_starts_with($action, 'admin_siswa') ? 'active' : '' ?>">
            <i class="bi bi-people"></i>
            Data Siswa
        </a>
        <a href="index.php?action=admin_guru" class="<?= str_starts_with($action, 'admin_guru') ? 'active' : '' ?>">
            <i class="bi bi-person-badge"></i>
            Data Guru
        </a>
        <a href="index.php?action=admin_kelas" class="<?= str_starts_with($action, 'admin_kelas') ? 'active' : '' ?>">
            <i class="bi bi-door-open"></i>
            Data Kelas
        </a>
        <a href="index.php?action=admin_kategori" class="<?= str_starts_with($action, 'admin_kategori') ? 'active' : '' ?>">
            <i class="bi bi-tags"></i>
            Kategori Pelanggaran
        </a>
        <a href="index.php?action=admin_pelanggaran" class="<?= str_starts_with($action, 'admin_pelanggaran') ? 'active' : '' ?>">
            <i class="bi bi-clipboard-data"></i>
            Data Pelanggaran
        </a>
        <a href="index.php?action=admin_cetak" class="<?= $action === 'admin_cetak' ? 'active' : '' ?>">
            <i class="bi bi-printer"></i>
            Cetak Rekap
        </a>
    <?php endif; ?>

    <?php if ($role === 'guru'): ?>
        <a href="index.php?action=guru_pelanggaran" class="<?= str_starts_with($action, 'guru_pelanggaran') ? 'active' : '' ?>">
            <i class="bi bi-plus-square"></i>
            Input Pelanggaran
        </a>
        <a href="index.php?action=guru_riwayat" class="<?= $action === 'guru_riwayat' ? 'active' : '' ?>">
            <i class="bi bi-clock-history"></i>
            Riwayat Laporan
        </a>
    <?php endif; ?>

    <?php if ($role === 'siswa'): ?>
        <a href="index.php?action=siswa_riwayat" class="<?= $action === 'siswa_riwayat' ? 'active' : '' ?>">
            <i class="bi bi-list-ul"></i>
            Riwayat Pelanggaran
        </a>
    <?php endif; ?>
</div>
