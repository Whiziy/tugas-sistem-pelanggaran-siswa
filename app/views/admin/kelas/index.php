<?php

require_once __DIR__ . '/../../../config/Helpers.php';

$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kelas</title>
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
                    <h2 class="mb-1">Data Kelas</h2>
                    <span class="text-muted">Daftar kelas yang tersedia.</span>
                </div>
                <a href="index.php?action=admin_kelas_form" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Kelas
                </a>
            </div>

            <div class="card shadow-sm mb-3">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <h5 class="mb-1">Impor dari Excel</h5>
                        <div class="text-muted small">Unduh template, isi nama kelas, lalu unggah kembali.</div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <a href="index.php?action=admin_kelas_template" class="btn btn-outline-success">
                            <i class="bi bi-download"></i> Unduh Template
                        </a>
                        <form action="index.php?action=admin_kelas_import" method="post" enctype="multipart/form-data" class="d-flex flex-wrap align-items-center gap-2">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                            <input type="file" name="file_excel" accept=".xlsx" class="form-control form-control-sm" style="max-width: 230px;" required>
                            <button type="submit" class="btn btn-primary btn-sm">Impor</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Kelas</th>
                                    <th>Jumlah Siswa</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($daftarKelas as $kelas): ?>
                                    <tr>
                                        <td><?= e($kelas['nama_kelas']) ?></td>
                                        <td><?= (int) $kelas['jumlah_siswa'] ?></td>
                                        <td class="text-end">
                                            <a href="index.php?action=admin_kelas_form&id=<?= (int) $kelas['id_kelas'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form action="index.php?action=admin_kelas_hapus" method="post" class="d-inline" onsubmit="return confirm('Hapus kelas ini?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="id_kelas" value="<?= (int) $kelas['id_kelas'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($daftarKelas)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada kelas.</td>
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
