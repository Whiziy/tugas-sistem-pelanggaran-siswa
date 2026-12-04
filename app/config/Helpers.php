<?php

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function format_tanggal(?string $tanggal, bool $singkat = false): string
{
    if (empty($tanggal)) {
        return '-';
    }

    $bulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    $bulan_singkat = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    $waktu = strtotime($tanggal);
    if ($waktu === false) {
        return '-';
    }

    $nama_bulan = $singkat ? $bulan_singkat[(int) date('n', $waktu)] : $bulan[(int) date('n', $waktu)];

    return date('j', $waktu) . ' ' . $nama_bulan . ' ' . date('Y', $waktu);
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_valid(?string $token): bool
{
    return isset($_SESSION['csrf_token'])
        && is_string($token)
        && hash_equals($_SESSION['csrf_token'], $token);
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit();
}

function validasi_file_excel(?array $file): ?string
{
    if ($file === null || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || empty($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        return 'Pilih file Excel yang akan diimpor.';
    }

    if (strtolower(pathinfo($file['name'] ?? '', PATHINFO_EXTENSION)) !== 'xlsx') {
        return 'Format file harus .xlsx.';
    }

    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return 'Ukuran file maksimal 2 MB.';
    }

    return null;
}

