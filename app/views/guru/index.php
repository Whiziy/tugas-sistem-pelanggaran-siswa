<?php

require_once __DIR__ . '/../../config/Helpers.php';

$pengguna = $_SESSION['user'];
$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="container mt-5">
            <?php if (isset($_GET['denied'])): ?>
                <div class="alert alert-danger" role="alert">
                    Anda tidak memiliki hak akses untuk membuka halaman atau fitur tersebut.
                </div>
            <?php endif; ?>

            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert">
                    <?= e($flash['message']) ?>
                </div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">Dashboard Guru</h2>
                    <span class="text-muted">
                        Login sebagai: <strong><?= e($pengguna['nama_lengkap']) ?></strong>
                        (<?= e($pengguna['username']) ?>) - Guru
                    </span>
                </div>
                <form method="POST" action="index.php?action=logout" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin logout?');">Logout</button>
                </form>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Laporan Saya</span>
                            <div class="fs-3 fw-bold"><?= (int) $statistik['total_laporan'] ?></div>
                            <span class="text-muted small">Total pelanggaran yang Anda catat</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Siswa Terlapor</span>
                            <div class="fs-3 fw-bold"><?= (int) $statistik['total_siswa'] ?></div>
                            <span class="text-muted small">Siswa berbeda dalam laporan Anda</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Poin Diberikan</span>
                            <div class="fs-3 fw-bold"><?= (int) $statistik['total_poin'] ?></div>
                            <span class="text-muted small">Akumulasi poin dari laporan Anda</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="mb-1">Laporan Terakhir Saya</h5>
                            <p class="text-muted small mb-3">Enam catatan terbaru yang Anda input.</p>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered align-middle mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Siswa</th>
                                            <th>Pelanggaran</th>
                                            <th class="text-end">Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($laporan)): ?>
                                            <?php foreach ($laporan as $catatan): ?>
                                                <tr>
                                                    <td class="text-nowrap"><?= e(format_tanggal($catatan['tanggal'], true)) ?></td>
                                                    <td>
                                                        <?= e($catatan['nama_siswa']) ?>
                                                        <span class="text-muted small d-block"><?= e($catatan['nama_kelas']) ?></span>
                                                    </td>
                                                    <td>
                                                        <?= e($catatan['nama_pelanggaran']) ?>
                                                        <?php if ($catatan['keterangan']): ?>
                                                            <span class="text-muted small d-block"><?= e($catatan['keterangan']) ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="text-end fw-semibold"><?= (int) $catatan['point'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada laporan dari akun ini.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5>Input Pelanggaran</h5>
                            <p class="text-muted mb-3">Catat pelanggaran baru dengan mencari nama atau NIS siswa.</p>
                            <a href="index.php?action=guru_pelanggaran" class="btn btn-primary btn-sm">Buka Form</a>
                            <a href="index.php?action=guru_riwayat" class="btn btn-outline-secondary btn-sm">Lihat Riwayat</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
