<?php

require_once __DIR__ . '/../../../config/Helpers.php';

$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Guru</title>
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
                    <h2 class="mb-1">Data Guru</h2>
                    <span class="text-muted">Kelola akun guru yang bisa mencatat pelanggaran.</span>
                </div>
                <a href="index.php?action=admin_guru_form" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Guru
                </a>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="mb-1">Impor dari Excel</h5>
                        <div class="text-muted small">Unduh template, isi datanya, lalu unggah kembali. Baris kosong dilewati.</div>
                        <div class="text-muted small">Password kosong otomatis memakai <code>guru123</code>.</div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="index.php?action=admin_guru_template" class="btn btn-outline-success">
                            <i class="bi bi-download"></i> Unduh Template
                        </a>
                        <form action="index.php?action=admin_guru_import" method="post" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center gap-2">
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
                        <input type="hidden" name="action" value="admin_guru">
                        <div class="col-md-6">
                            <input type="text" name="cari" class="form-control" placeholder="Cari nama atau username" value="<?= e($keyword ?? '') ?>">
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
                                    <th>Username</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($daftarGuru as $guru): ?>
                                    <tr>
                                        <td><?= e($guru['nama']) ?></td>
                                        <td><?= e($guru['username']) ?></td>
                                        <td class="text-end">
                                            <a href="index.php?action=admin_guru_form&id=<?= (int) $guru['id_guru'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form action="index.php?action=admin_guru_hapus" method="post" class="d-inline" onsubmit="return confirm('Hapus data guru ini?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="id_guru" value="<?= (int) $guru['id_guru'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($daftarGuru)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada data guru.</td>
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
