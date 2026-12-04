<?php

require_once __DIR__ . '/../../config/Helpers.php';

$penandatangan = $_SESSION['user']['nama_lengkap'] ?? 'Petugas Sekolah';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Panggilan Orang Tua</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #fff;
        }

        .surat {
            max-width: 720px;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="no-print mb-4 d-flex gap-2">
            <button type="button" class="btn btn-primary" onclick="window.print()">Cetak</button>
            <a href="index.php?action=<?= e($_SESSION['user']['role'] === 'admin' ? 'admin' : 'guru_riwayat') ?>" class="btn btn-outline-secondary">Kembali</a>
        </div>

        <div class="surat mx-auto">
            <div class="text-center mb-4">
                <h4 class="mb-1">SURAT PANGGILAN ORANG TUA/WALI</h4>
                <p class="text-muted mb-0">Tanggal: <?= e(format_tanggal($panggilan['tanggal'])) ?></p>
            </div>

            <p class="mb-4">Kepada Yth.<br>Bapak/Ibu Orang Tua/Wali dari <strong><?= e($panggilan['nama']) ?></strong><br>di tempat</p>

            <p>Dengan hormat,</p>

            <p>
                Kami sampaikan bahwa siswa berikut telah mencapai total poin pelanggaran yang telah ditetapkan:
            </p>

            <table class="table table-sm table-borderless w-auto mb-4">
                <tbody>
                    <tr>
                        <th class="pe-4">Nama</th>
                        <td><?= e($panggilan['nama']) ?></td>
                    </tr>
                    <tr>
                        <th class="pe-4">NIS</th>
                        <td><?= e($panggilan['nis']) ?></td>
                    </tr>
                    <tr>
                        <th class="pe-4">Kelas</th>
                        <td><?= e($panggilan['nama_kelas']) ?></td>
                    </tr>
                    <tr>
                        <th class="pe-4">Total Poin</th>
                        <td><?= (int) $panggilan['total_poin'] ?> poin</td>
                    </tr>
                </tbody>
            </table>

            <p>
                Total poin tersebut sudah mencapai batas <?= (int) PanggilanModel::BATAS_POIN ?> poin. Kami mengundang
                Bapak/Ibu untuk hadir di sekolah guna membahas pembinaan siswa. Mohon membawa surat ini saat datang.
            </p>

            <p>Demikian surat ini kami sampaikan. Atas perhatian Bapak/Ibu, kami ucapkan terima kasih.</p>

            <div class="mt-5 d-flex justify-content-end">
                <div class="text-center">
                    <p class="mb-5">Petugas Sekolah,</p>
                    <p class="mb-0"><strong><?= e($penandatangan) ?></strong></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
