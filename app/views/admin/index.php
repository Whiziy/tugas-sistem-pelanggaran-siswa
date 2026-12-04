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
    <title>Dashboard Admin</title>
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
                    <h2 class="mb-1">Dashboard Admin</h2>
                    <span class="text-muted">
                        Login sebagai: <strong><?= e($pengguna['nama_lengkap']) ?></strong>
                        (<?= e($pengguna['username']) ?>) - Admin
                    </span>
                </div>
                <form method="POST" action="index.php?action=logout" class="d-inline">
                    <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin logout?');">Logout</button>
                </form>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Siswa</span>
                            <div class="fs-3 fw-bold"><?= $totalSiswa ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Guru</span>
                            <div class="fs-3 fw-bold"><?= $totalGuru ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Kelas</span>
                            <div class="fs-3 fw-bold"><?= $totalKelas ?></div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <span class="text-muted small">Kategori Pelanggaran</span>
                            <div class="fs-3 fw-bold"><?= $totalKategori ?></div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($panggilan)): ?>
                <div class="alert alert-warning">
                    <h6 class="alert-heading">Panggilan Orang Tua</h6>
                    <p class="mb-2">Siswa berikut sudah mencapai <?= (int) PanggilanModel::BATAS_POIN ?> poin atau lebih.</p>
                    <ul class="mb-0">
                        <?php foreach ($panggilan as $itemPanggilan): ?>
                            <li class="mb-1">
                                <?= e($itemPanggilan['nama']) ?>
                                (<?= e($itemPanggilan['nama_kelas']) ?>, <?= (int) $itemPanggilan['total_poin'] ?> poin)
                                <a href="index.php?action=admin_cetak_panggilan&id=<?= (int) $itemPanggilan['id_siswa'] ?>" target="_blank">Cetak surat</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="mb-1">Poin Tertinggi</h5>
                            <p class="text-muted small mb-3">Akumulasi seluruh pelanggaran yang tercatat.</p>

                            <div class="table-responsive">
                                <table class="table table-striped table-bordered align-middle mb-0">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Siswa</th>
                                            <th>Kelas</th>
                                            <th class="text-end">Total Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($poinTertinggi)): ?>
                                            <?php foreach ($poinTertinggi as $i => $siswa): ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>
                                                    <td><?= e($siswa['nama']) ?></td>
                                                    <td><?= e($siswa['nama_kelas']) ?></td>
                                                    <td class="text-end fw-semibold"><?= (int) $siswa['total_poin'] ?> poin</td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada data siswa.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card shadow-sm h-100">
                        <div class="card-body">
                            <h5 class="mb-1">Pelanggaran Terbaru</h5>
                            <p class="text-muted small mb-3">Lima catatan terakhir dari seluruh guru.</p>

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
                                        <?php if (!empty($pelanggaranTerbaru)): ?>
                                            <?php foreach ($pelanggaranTerbaru as $catatan): ?>
                                                <tr>
                                                    <td class="text-nowrap"><?= e(format_tanggal($catatan['tanggal'], true)) ?></td>
                                                    <td>
                                                        <?= e($catatan['nama_siswa']) ?>
                                                        <span class="text-muted small d-block"><?= e($catatan['nama_kelas']) ?></span>
                                                    </td>
                                                    <td>
                                                        <?= e($catatan['nama_pelanggaran']) ?>
                                                        <span class="text-muted small d-block"><?= e($catatan['nama_guru']) ?></span>
                                                    </td>
                                                    <td class="text-end fw-semibold"><?= (int) $catatan['point'] ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr>
                                                <td colspan="4" class="text-center text-muted">Belum ada pelanggaran tercatat.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
