<?php

require_once __DIR__ . '/../../../config/Helpers.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Pelanggaran</title>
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
            <div class="d-flex gap-2">
                <form method="get" class="d-flex gap-2">
                    <input type="hidden" name="action" value="admin_cetak">
                    <select name="id_kelas" class="form-select">
                        <option value="0">Semua kelas</option>
                        <?php foreach ($semuaKelas as $kelas): ?>
                            <option value="<?= (int) $kelas['id_kelas'] ?>" <?= (int) $kelas['id_kelas'] === (int) ($_GET['id_kelas'] ?? 0) ? 'selected' : '' ?>>
                                <?= e($kelas['nama_kelas']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-outline-primary">Terapkan</button>
                </form>
                <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
            </div>
        </div>

        <h3 class="text-center mb-1">Rekap Pelanggaran Siswa</h3>
        <p class="text-center text-muted mb-4"><?= e($nama_kelas) ?></p>

        <h5>Rekap per Kelas</h5>
        <table class="table table-bordered mb-5">
            <thead class="table-light">
                <tr>
                    <th>Kelas</th>
                    <th class="text-end">Jumlah Kasus</th>
                    <th class="text-end">Total Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rekapKelas as $rekap): ?>
                    <tr>
                        <td><?= e($rekap['nama_kelas']) ?></td>
                        <td class="text-end"><?= (int) $rekap['total_kasus'] ?></td>
                        <td class="text-end"><?= (int) $rekap['total_poin'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <h5>Rekap per Siswa</h5>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>NIS</th>
                    <th>Kelas</th>
                    <th class="text-end">Jumlah Kasus</th>
                    <th class="text-end">Total Poin</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rekapSiswa as $index => $siswa): ?>
                    <tr>
                        <td><?= $index + 1 ?></td>
                        <td><?= e($siswa['nama']) ?></td>
                        <td><?= e($siswa['nis']) ?></td>
                        <td><?= e($siswa['nama_kelas']) ?></td>
                        <td class="text-end"><?= (int) $siswa['total_kasus'] ?></td>
                        <td class="text-end"><?= (int) $siswa['total_poin'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($rekapSiswa)): ?>
                    <tr>
                        <td colspan="6" class="text-center text-muted">Tidak ada data.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
