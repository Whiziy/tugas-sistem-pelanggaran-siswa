<?php

class Auth
{
    private const PERMISSIONS = [
        'view_admin' => ['admin'],
        'view_guru' => ['guru'],
        'view_siswa' => ['siswa'],
    ];

    public static function role(): ?string
    {
        return $_SESSION['user']['role'] ?? null;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function can(string $permission): bool
    {
        $role = self::role();

        if ($role === null) {
            return false;
        }

        return in_array($role, self::PERMISSIONS[$permission] ?? [], true);
    }

    public static function require(string $permission): void
    {
        if (!self::can($permission)) {
            redirect('index.php?action=' . self::dashboardAction() . '&denied=1');
        }
    }

    public static function dashboardAction(): string
    {
        return match (self::role()) {
            'admin' => 'admin',
            'guru' => 'guru',
            'siswa' => 'siswa',
            default => 'login',
        };
    }

    public static function label(): string
    {
        return match (self::role()) {
            'admin' => 'Admin',
            'guru' => 'Guru',
            'siswa' => 'Siswa',
            default => '',
        };
    }
}

function cekLogin(): void
{
    if (!isset($_SESSION['user'])) {
        redirect('index.php?action=login');
    }
}

function cekRole(string $role): void
{
    cekLogin();

    if (Auth::role() !== $role) {
        redirect('index.php?action=' . Auth::dashboardAction() . '&denied=1');
    }
}

function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id' => (int) $user['id_user'],
        'username' => $user['username'],
        'nama_lengkap' => $user['nama_lengkap'],
        'role' => $user['role'],
        'id_guru' => $user['id_guru'] !== null ? (int) $user['id_guru'] : null,
        'id_siswa' => $user['id_siswa'] !== null ? (int) $user['id_siswa'] : null,
        'id_kelas' => $user['id_kelas'] !== null ? (int) $user['id_kelas'] : null,
        'nama_kelas' => $user['nama_kelas'],
    ];
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
}
