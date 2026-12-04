<?php

require_once __DIR__ . '/../../../config/Helpers.php';

$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Siswa</title>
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
                    <h2 class="mb-1">Data Siswa</h2>
                    <span class="text-muted">Kelola akun dan data siswa.</span>
                </div>
                <a href="index.php?action=admin_siswa_form" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Siswa
                </a>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="mb-1">Impor dari Excel</h5>
                        <div class="text-muted small">Unduh template, isi datanya, lalu unggah kembali. Baris kosong dilewati.</div>
                        <div class="text-muted small">Password kosong otomatis memakai <code>siswa123</code>.</div>
                        <div class="text-muted small">Kelas tersedia: <?= e(implode(', ', array_column($daftarKelas, 'nama_kelas'))) ?></div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="index.php?action=admin_siswa_template" class="btn btn-outline-success">
                            <i class="bi bi-download"></i> Unduh Template
                        </a>
                        <form action="index.php?action=admin_siswa_import" method="post" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center gap-2">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="file" name="file_excel" accept=".xlsx" class="form-control form-control-sm" style="max-width: 230px;" required>
                            <button type="submit" class="btn btn-primary btn-sm">Impor</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="get" class="row g-2 mb-3">
                        <input type="hidden" name="action" value="admin_siswa">
                        <div class="col-md-6">
                            <input type="text" name="cari" class="form-control" placeholder="Cari nama, NIS, atau kelas" value="<?= e($keyword ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100">Cari</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>NIS</th>
                                    <th>Kelas</th>
                                    <th>Username</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($daftarSiswa as $siswa): ?>
                                    <tr>
                                        <td><?= e($siswa['nama']) ?></td>
                                        <td><?= e($siswa['nis']) ?></td>
                                        <td><?= e($siswa['nama_kelas']) ?></td>
                                        <td><?= e($siswa['username']) ?></td>
                                        <td class="text-end">
                                            <a href="index.php?action=admin_siswa_form&id=<?= (int) $siswa['id_siswa'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form action="index.php?action=admin_siswa_hapus" method="post" class="d-inline" onsubmit="return confirm('Hapus siswa ini beserta seluruh riwayat pelanggarannya?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="id_siswa" value="<?= (int) $siswa['id_siswa'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($daftarSiswa)): ?>
                                    <tr>
                                        <td colspan="5" class="text-center text-muted py-4">Belum ada data siswa.</td>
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
