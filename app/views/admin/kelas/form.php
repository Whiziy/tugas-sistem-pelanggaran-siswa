<?php

require_once __DIR__ . '/../../../config/Helpers.php';

$flash = take_flash();
$edit = $kelas !== null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $edit ? 'Edit Kelas' : 'Tambah Kelas' ?></title>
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
                <h2 class="mb-0"><?= $edit ? 'Edit Kelas' : 'Tambah Kelas' ?></h2>
                <a href="index.php?action=admin_kelas" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <form action="index.php?action=admin_kelas_simpan" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id_kelas" value="<?= (int) ($kelas['id_kelas'] ?? 0) ?>">

                        <div class="mb-3">
                            <label class="form-label">Nama kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" value="<?= e($kelas['nama_kelas'] ?? '') ?>" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
