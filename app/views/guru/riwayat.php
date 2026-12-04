<?php

require_once __DIR__ . '/../../config/Helpers.php';

$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Laporan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="container mt-5">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <h2 class="mb-1">Riwayat Laporan</h2>
            <p class="text-muted mb-4">Semua pelanggaran yang Anda catat.</p>

            <?php if (!empty($panggilan)): ?>
                <div class="alert alert-warning">
                    <h6 class="alert-heading">Panggilan Orang Tua</h6>
                    <p class="mb-2">Siswa berikut sudah mencapai <?= (int) PanggilanModel::BATAS_POIN ?> poin atau lebih.</p>
                    <ul class="mb-0">
                        <?php foreach ($panggilan as $itemPanggilan): ?>
                            <li class="mb-1">
                                <?= e($itemPanggilan['nama']) ?>
                                (<?= e($itemPanggilan['nama_kelas']) ?>, <?= (int) $itemPanggilan['total_poin'] ?> poin)
                                <a href="index.php?action=guru_cetak_panggilan&id=<?= (int) $itemPanggilan['id_siswa'] ?>" target="_blank">Cetak surat</a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Pelanggaran</th>
                                    <th>Poin</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $item): ?>
                                    <tr>
                                        <td><?= e(format_tanggal($item['tanggal'], true)) ?></td>
                                        <td>
                                            <?= e($item['nama_siswa']) ?>
                                            <div class="text-muted small"><?= e($item['nis']) ?></div>
                                        </td>
                                        <td><?= e($item['nama_kelas']) ?></td>
                                        <td>
                                            <?= e($item['nama_pelanggaran']) ?>
                                            <?php if (!empty($item['keterangan'])): ?>
                                                <div class="text-muted small"><?= e($item['keterangan']) ?></div>
                                            <?php endif; ?>
                                        </td>
                                        <td><span class="badge bg-secondary"><?= (int) $item['point'] ?></span></td>
                                        <td class="text-end">
                                            <a href="index.php?action=guru_pelanggaran_edit&id=<?= (int) $item['id_pelanggaran'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($riwayat)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">Belum ada laporan.</td>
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
