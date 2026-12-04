<?php

require_once __DIR__ . '/../../config/Helpers.php';

$flash = take_flash();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Pelanggaran</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <?php require_once __DIR__ . '/../layouts/sidebar.php'; ?>

    <div class="main-content">
        <div class="container mt-5">
            <?php if ($flash): ?>
                <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
            <?php endif; ?>

            <h2 class="mb-1">Input Pelanggaran</h2>
            <p class="text-muted mb-4">Cari siswa, pilih salah satu, lalu isi detail pelanggaran.</p>

            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <form method="get" class="row g-2" id="form-cari-siswa" autocomplete="off">
                        <input type="hidden" name="action" value="guru_pelanggaran">
                        <input type="hidden" name="pilih" id="pilih-siswa" value="<?= (int) ($dipilih ?? 0) ?>">
                        <div class="col-md-5">
                            <div class="position-relative">
                                <input type="text" name="cari" id="cari-siswa" class="form-control" placeholder="Cari nama atau NIS siswa" value="<?= e($keyword ?? '') ?>" autocomplete="off" aria-autocomplete="list" aria-expanded="false" aria-controls="saran-siswa">
                                <div id="saran-siswa" class="list-group position-absolute w-100 shadow-sm d-none" style="z-index: 1050; max-height: 320px; overflow-y: auto;" role="listbox" aria-label="Saran siswa"></div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <select name="id_kelas" id="kelas-cari" class="form-select">
                                <option value="0">Semua kelas</option>
                                <?php foreach ($daftarKelas as $kelas): ?>
                                    <option value="<?= (int) $kelas['id_kelas'] ?>" <?= (int) ($idKelas ?? 0) === (int) $kelas['id_kelas'] ? 'selected' : '' ?>>
                                        <?= e($kelas['nama_kelas']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100">Cari Siswa</button>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($keyword !== '' && empty($hasilCari)): ?>
                <div class="alert alert-warning">Tidak ada siswa yang cocok dengan pencarian "<?= e($keyword) ?>".</div>
            <?php endif; ?>

            <?php if (!empty($hasilCari)): ?>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <form action="index.php?action=guru_pelanggaran_simpan" method="post">
                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">

                            <div class="table-responsive mb-3">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th></th>
                                            <th>Nama</th>
                                            <th>NIS</th>
                                            <th>Kelas</th>
                                            <th class="text-end">Total Poin</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($hasilCari as $siswa): ?>
                                            <tr class="<?= (int) ($dipilih ?? 0) === (int) $siswa['id_siswa'] ? 'table-active' : '' ?>">
                                                <td>
                                                    <input type="radio" class="form-check-input" name="id_siswa" value="<?= (int) $siswa['id_siswa'] ?>" <?= (int) ($dipilih ?? 0) === (int) $siswa['id_siswa'] ? 'checked' : '' ?> required>
                                                </td>
                                                <td><?= e($siswa['nama']) ?></td>
                                                <td><?= e($siswa['nis']) ?></td>
                                                <td><?= e($siswa['nama_kelas']) ?></td>
                                                <td class="text-end"><?= (int) $siswa['total_poin'] ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Kategori pelanggaran</label>
                                    <select name="id_kategori" class="form-select" id="kategori" required>
                                        <option value="">Pilih kategori</option>
                                        <?php foreach ($daftarKategori as $kategori): ?>
                                            <option value="<?= (int) $kategori['id_kategori'] ?>" data-point="<?= (int) $kategori['point'] ?>">
                                                <?= e($kategori['nama_pelanggaran']) ?> (<?= (int) $kategori['point'] ?> poin)
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="form-text">Poin: <span id="poin-kategori">-</span></div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="<?= e(date('Y-m-d')) ?>" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Keterangan</label>
                                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Opsional"></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-4">Simpan Pelanggaran</button>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        const kategori = document.getElementById('kategori');
        if (kategori) {
            kategori.addEventListener('change', function () {
                const opsi = this.options[this.selectedIndex];
                document.getElementById('poin-kategori').textContent = opsi.dataset.point || '-';
            });
        }

        const formCari = document.getElementById('form-cari-siswa');
        const inputCari = document.getElementById('cari-siswa');
        const kelasCari = document.getElementById('kelas-cari');
        const pilihSiswa = document.getElementById('pilih-siswa');
        const saranSiswa = document.getElementById('saran-siswa');
        let timerSaran = null;
        let batalkanSaran = null;
        let daftarSaran = [];
        let indeksAktif = -1;

        function tutupSaran() {
            saranSiswa.classList.add('d-none');
            saranSiswa.innerHTML = '';
            inputCari.setAttribute('aria-expanded', 'false');
            daftarSaran = [];
            indeksAktif = -1;
        }

        function tandaiSaran(index) {
            indeksAktif = index;
            saranSiswa.querySelectorAll('[data-index]').forEach(function (tombol) {
                const aktif = Number(tombol.dataset.index) === index;
                tombol.classList.toggle('active', aktif);
                tombol.setAttribute('aria-selected', aktif ? 'true' : 'false');
                if (aktif) {
                    tombol.scrollIntoView({ block: 'nearest' });
                }
            });
        }

        function pilihSaran(index) {
            const siswa = daftarSaran[index];
            if (!siswa) {
                return;
            }

            inputCari.value = siswa.nama;
            pilihSiswa.value = siswa.id_siswa;
            tutupSaran();

            if (formCari.requestSubmit) {
                formCari.requestSubmit();
            } else {
                formCari.submit();
            }
        }

        function tampilkanSaran(data) {
            daftarSaran = data.slice(0, 8);
            saranSiswa.innerHTML = '';

            if (daftarSaran.length === 0) {
                tutupSaran();
                return;
            }

            daftarSaran.forEach(function (siswa, index) {
                const tombol = document.createElement('button');
                tombol.type = 'button';
                tombol.className = 'list-group-item list-group-item-action';
                tombol.dataset.index = index;
                tombol.setAttribute('role', 'option');
                tombol.setAttribute('aria-selected', 'false');

                const isi = document.createElement('div');
                isi.className = 'd-flex justify-content-between align-items-start gap-3';

                const kiri = document.createElement('div');
                const nama = document.createElement('div');
                nama.className = 'fw-semibold';
                nama.textContent = siswa.nama;
                const detail = document.createElement('div');
                detail.className = 'small text-muted';
                detail.textContent = siswa.nis + ' · ' + siswa.nama_kelas;
                kiri.append(nama, detail);

                const poin = document.createElement('span');
                poin.className = 'badge text-bg-secondary';
                poin.textContent = siswa.total_poin + ' poin';

                isi.append(kiri, poin);
                tombol.append(isi);
                tombol.addEventListener('click', function () {
                    pilihSaran(index);
                });
                saranSiswa.append(tombol);
            });

            saranSiswa.classList.remove('d-none');
            inputCari.setAttribute('aria-expanded', 'true');
            indeksAktif = -1;
        }

        function cariSaran() {
            const keyword = inputCari.value.trim();
            if (keyword.length < 2) {
                tutupSaran();
                return;
            }

            if (batalkanSaran) {
                batalkanSaran.abort();
            }
            batalkanSaran = new AbortController();

            const params = new URLSearchParams({
                action: 'guru_cari_siswa',
                cari: keyword,
                id_kelas: kelasCari.value
            });

            fetch('index.php?' + params.toString(), {
                headers: { 'Accept': 'application/json' },
                signal: batalkanSaran.signal
            })
                .then(function (response) {
                    return response.ok ? response.json() : [];
                })
                .then(function (data) {
                    tampilkanSaran(Array.isArray(data) ? data : []);
                })
                .catch(function (error) {
                    if (error.name !== 'AbortError') {
                        tutupSaran();
                    }
                });
        }

        inputCari.addEventListener('input', function () {
            pilihSiswa.value = '';
            clearTimeout(timerSaran);
            timerSaran = setTimeout(cariSaran, 250);
        });

        kelasCari.addEventListener('change', function () {
            pilihSiswa.value = '';
            if (inputCari.value.trim().length >= 2) {
                cariSaran();
            } else {
                tutupSaran();
            }
        });

        inputCari.addEventListener('keydown', function (event) {
            if (saranSiswa.classList.contains('d-none')) {
                return;
            }

            if (event.key === 'ArrowDown') {
                event.preventDefault();
                tandaiSaran(Math.min(indeksAktif + 1, daftarSaran.length - 1));
            } else if (event.key === 'ArrowUp') {
                event.preventDefault();
                tandaiSaran(Math.max(indeksAktif - 1, 0));
            } else if (event.key === 'Enter' && indeksAktif >= 0) {
                event.preventDefault();
                pilihSaran(indeksAktif);
            } else if (event.key === 'Escape') {
                tutupSaran();
            }
        });

        document.addEventListener('click', function (event) {
            if (event.target !== inputCari && !saranSiswa.contains(event.target)) {
                tutupSaran();
            }
        });
    </script>
</body>
</html>
