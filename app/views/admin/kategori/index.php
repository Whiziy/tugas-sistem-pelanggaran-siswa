<?php

require_once __DIR__ . '/../../../config/Helpers.php';

$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kategori Pelanggaran</title>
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
                    <h2 class="mb-1">Kategori Pelanggaran</h2>
                    <span class="text-muted">Atur jenis pelanggaran dan poinnya.</span>
                </div>
                <a href="index.php?action=admin_kategori_form" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah Kategori
                </a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form method="get" class="row g-2 mb-3">
                        <input type="hidden" name="action" value="admin_kategori">
                        <div class="col-md-6">
                            <input type="text" name="cari" class="form-control" placeholder="Cari nama pelanggaran" value="<?= e($keyword ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100">Cari</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama Pelanggaran</th>
                                    <th>Poin</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($daftarKategori as $kategori): ?>
                                    <tr>
                                        <td><?= e($kategori['nama_pelanggaran']) ?></td>
                                        <td><span class="badge bg-secondary"><?= (int) $kategori['point'] ?> poin</span></td>
                                        <td class="text-end">
                                            <a href="index.php?action=admin_kategori_form&id=<?= (int) $kategori['id_kategori'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form action="index.php?action=admin_kategori_hapus" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?');">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                                <input type="hidden" name="id_kategori" value="<?= (int) $kategori['id_kategori'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($daftarKategori)): ?>
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Belum ada kategori pelanggaran.</td>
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
