<?php

require_once __DIR__ . '/../../config/Helpers.php';

$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pelanggaran</title>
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
                <h2 class="mb-0">Edit Pelanggaran</h2>
                <a href="index.php?action=guru_riwayat" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="mb-4">
                        <strong><?= e($pelanggaran['nama_siswa']) ?></strong>
                        <span class="text-muted">(<?= e($pelanggaran['nama_kelas']) ?> - <?= e($pelanggaran['nis']) ?>)</span>
                    </p>

                    <form action="index.php?action=guru_pelanggaran_update" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                        <input type="hidden" name="id_pelanggaran" value="<?= (int) $pelanggaran['id_pelanggaran'] ?>">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Kategori pelanggaran</label>
                                <select name="id_kategori" class="form-select" id="kategori" required>
                                    <?php foreach ($daftarKategori as $kategori): ?>
                                        <option value="<?= (int) $kategori['id_kategori'] ?>" data-point="<?= (int) $kategori['point'] ?>" <?= (int) $pelanggaran['id_kategori'] === (int) $kategori['id_kategori'] ? 'selected' : '' ?>>
                                            <?= e($kategori['nama_pelanggaran']) ?> (<?= (int) $kategori['point'] ?> poin)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <div class="form-text">Poin: <span id="poin-kategori">-</span></div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal" class="form-control" value="<?= e($pelanggaran['tanggal']) ?>" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="3"><?= e($pelanggaran['keterangan']) ?></textarea>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary mt-4">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const kategori = document.getElementById('kategori');
        if (kategori) {
            const tampilkanPoin = function () {
                const opsi = this.options[this.selectedIndex];
                document.getElementById('poin-kategori').textContent = opsi.dataset.point || '-';
            };

            kategori.addEventListener('change', tampilkanPoin);
            tampilkanPoin.call(kategori);
        }
    </script>
</body>
</html>
