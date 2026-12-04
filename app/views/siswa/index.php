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
    <title>Dashboard Siswa</title>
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
                    <h2 class="mb-1">Dashboard Siswa</h2>
                    <span class="text-muted">
                        Login sebagai: <strong><?= e($pengguna['nama_lengkap']) ?></strong>
                        (<?= e($pengguna['username']) ?>) - Siswa
                    </span>
                </div>
                <form method="POST" action="index.php?action=logout" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin logout?');">Logout</button>
                </form>
            </div>

            <?php if ($totalPoin >= PanggilanModel::BATAS_POIN): ?>
                <div class="alert alert-warning border-warning shadow-sm mb-4" role="alert">
                    <h5 class="alert-heading">Panggilan Orang Tua</h5>
                    <p class="mb-1">
                        Poin pelanggaran Anda sudah mencapai <strong><?= (int) $totalPoin ?> poin</strong>.
                        Batas panggilan orang tua adalah <?= PanggilanModel::BATAS_POIN ?> poin.
                    </p>
                    <p class="mb-0">
                        Orang tua/wali diminta datang ke sekolah<?php if (!empty($panggilan['tanggal'])): ?>
                            pada <strong><?= e(format_tanggal($panggilan['tanggal'])) ?></strong><?php endif; ?>.
                    </p>
                </div>
            <?php endif; ?>

            <div class="card bg-dark text-white shadow-sm mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center g-4">
                        <div class="col-md-7">
                            <p class="text-white-50 mb-1">Total Poin Pelanggaran</p>
                            <div class="display-5 fw-bold"><?= (int) $totalPoin ?> <span class="fs-5">poin</span></div>
                            <p class="text-white-50 small mb-0">Dihitung dari seluruh pelanggaran yang tercatat atas nama Anda.</p>
                        </div>
                        <div class="col-md-5">
                            <div class="row">
                                <div class="col-6">
                                    <span class="text-white-50 small">Kelas</span>
                                    <div class="fw-semibold"><?= e($pengguna['nama_kelas'] ?? '-') ?></div>
                                </div>
                                <div class="col-6">
                                    <span class="text-white-50 small">Jumlah Catatan</span>
                                    <div class="fw-semibold"><?= (int) $jumlahPelanggaran ?> pelanggaran</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-1">Riwayat Pelanggaran</h5>
                    <p class="text-muted small mb-3">Sepuluh catatan terbaru, lengkap dengan guru pelapor.</p>

                    <div class="table-responsive">
                        <table class="table table-striped table-bordered align-middle mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Pelanggaran</th>
                                    <th>Keterangan</th>
                                    <th>Guru Pelapor</th>
                                    <th class="text-end">Poin</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($riwayat)): ?>
                                    <?php foreach ($riwayat as $catatan): ?>
                                        <tr>
                                            <td class="text-nowrap"><?= e(format_tanggal($catatan['tanggal'], true)) ?></td>
                                            <td><?= e($catatan['nama_pelanggaran']) ?></td>
                                            <td class="text-muted"><?= $catatan['keterangan'] ? e($catatan['keterangan']) : 'Tidak ada' ?></td>
                                            <td><?= e($catatan['nama_guru']) ?></td>
                                            <td class="text-end fw-semibold"><?= (int) $catatan['point'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Belum ada pelanggaran tercatat.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
