<?php

require_once __DIR__ . '/../../../config/Helpers.php';

$flash = take_flash();
$filterKelas = (int) ($id_kelas ?? 0);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once __DIR__ . '/../../layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="container mt-5">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">Data Pelanggaran</h2>
                    <span class="text-muted">Semua catatan pelanggaran siswa.</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="index.php?action=admin_cetak" class="btn btn-outline-secondary">
                        <i class="bi bi-printer"></i> Cetak Rekap
                    </a>
                    <a href="index.php?action=admin_cetak_riwayat&cari=<?= urlencode($keyword ?? '') ?>&id_kelas=<?= $filterKelas ?>" class="btn btn-outline-secondary" target="_blank">
                        <i class="bi bi-printer"></i> Cetak Riwayat
                    </a>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="get" class="row g-2 mb-3">
                        <input type="hidden" name="action" value="admin_pelanggaran">
                        <div class="col-md-4">
                            <input type="text" name="cari" class="form-control" placeholder="Cari nama atau NIS" value="<?= e($keyword ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="id_kelas" class="form-select">
                                <option value="0">Semua kelas</option>
                                <?php foreach ($daftarKelas as $kelas): ?>
                                    <option value="<?= (int) $kelas['id_kelas'] ?>" <?= $filterKelas === (int) $kelas['id_kelas'] ? 'selected' : '' ?>>
                                        <?= e($kelas['nama_kelas']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Siswa</th>
                                    <th>Kelas</th>
                                    <th>Pelanggaran</th>
                                    <th>Poin</th>
                                    <th>Guru</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($daftarPelanggaran as $item): ?>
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
                                        <td><?= e($item['nama_guru']) ?></td>
                                        <td class="text-end">
                                            <a href="index.php?action=admin_pelanggaran_form&id=<?= (int) $item['id_pelanggaran'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form action="index.php?action=admin_pelanggaran_hapus" method="post" class="d-inline" onsubmit="return confirm('Hapus catatan pelanggaran ini?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="id_pelanggaran" value="<?= (int) $item['id_pelanggaran'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($daftarPelanggaran)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center text-muted py-4">Belum ada catatan pelanggaran.</td>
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
