<?php

require_once __DIR__ . '/../../config/Helpers.php';

$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pelanggaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="container mt-5">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">Riwayat Pelanggaran</h2>
                    <span class="text-muted">Catatan pelanggaran atas nama Anda.</span>
                </div>
                <div class="text-end">
                    <div class="text-muted small">Total poin</div>
                    <div class="fs-3 fw-bold"><?= (int) $totalPoin ?></div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Pelanggaran</th>
                                    <th>Poin</th>
                                    <th>Dicatat oleh</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $item): ?>
                                    <tr>
                                        <td><?= e(format_tanggal($item['tanggal'], true)) ?></td>
                                        <td><?= e($item['nama_pelanggaran']) ?></td>
                                        <td><span class="badge bg-secondary"><?= (int) $item['point'] ?></span></td>
                                        <td><?= e($item['nama_guru']) ?></td>
                                        <td><?= e($item['keterangan'] ?: '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($riwayat)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Tidak ada catatan pelanggaran.</td>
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
