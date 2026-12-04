<?php

require_once __DIR__ . '/../../../config/Helpers.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pelanggaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body class="bg-white">
    <div class="container mt-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4 no-print">
            <a href="index.php?action=admin_pelanggaran" class="btn btn-outline-secondary">Kembali</a>
            <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
        </div>

        <h3 class="text-center mb-1">Riwayat Pelanggaran Siswa</h3>
        <p class="text-center text-muted mb-1"><?= e($nama_kelas) ?></p>
        <?php if ($judul_siswa !== null): ?>
            <p class="text-center text-muted mb-4">Pencarian: <?= e($judul_siswa) ?></p>
        <?php else: ?>
            <div class="mb-4"></div>
        <?php endif; ?>

        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Siswa</th>
                    <th>Kelas</th>
                    <th>Pelanggaran</th>
                    <th class="text-end">Poin</th>
                    <th>Guru Pelapor</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($daftarPelanggaran as $pelanggaran): ?>
                    <tr>
                        <td><?= e(format_tanggal($pelanggaran['tanggal'])) ?></td>
                        <td><?= e($pelanggaran['nama_siswa']) ?></td>
                        <td><?= e($pelanggaran['nama_kelas']) ?></td>
                        <td><?= e($pelanggaran['nama_pelanggaran']) ?></td>
                        <td class="text-end"><?= (int) $pelanggaran['point'] ?></td>
                        <td><?= e($pelanggaran['nama_guru']) ?></td>
                        <td><?= e($pelanggaran['keterangan'] ?: '-') ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($daftarPelanggaran)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Tidak ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
