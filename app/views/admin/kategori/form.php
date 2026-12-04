<?php

require_once __DIR__ . '/../../../config/Helpers.php';

$flash = take_flash();
$edit = $kategori !== null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $edit ? 'Edit Kategori' : 'Tambah Kategori' ?></title>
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
                <h2 class="mb-0"><?= $edit ? 'Edit Kategori' : 'Tambah Kategori' ?></h2>
                <a href="index.php?action=admin_kategori" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="index.php?action=admin_kategori_simpan" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id_kategori" value="<?= (int) ($kategori['id_kategori'] ?? 0) ?>">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label class="form-label">Nama pelanggaran</label>
                                <input type="text" name="nama_pelanggaran" class="form-control" value="<?= e($kategori['nama_pelanggaran'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Poin</label>
                                <input type="number" name="point" class="form-control" min="1" value="<?= (int) ($kategori['point'] ?? 10) ?>" required>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-4">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
