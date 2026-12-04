<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/Auth.php';
require_once __DIR__ . '/../config/Helpers.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            redirect('index.php?action=' . Auth::dashboardAction());
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!csrf_valid($_POST['csrf_token'] ?? null)) {
                $error = 'Sesi formulir tidak valid. Muat ulang halaman lalu coba lagi.';
            } else {
                $username = trim($_POST['username'] ?? '');
                $password = $_POST['password'] ?? '';
                $role = $_POST['role'] ?? '';
                $roleValid = in_array($role, ['admin', 'guru', 'siswa'], true);
                $lockUntil = (int) ($_SESSION['login_lock_until'] ?? 0);

                if ($lockUntil > time()) {
                    $error = 'Terlalu banyak percobaan. Coba lagi dalam ' . ($lockUntil - time()) . ' detik.';
                } elseif ($username === '' || $password === '') {
                    $error = 'Username dan password tidak boleh kosong.';
                } elseif (!$roleValid) {
                    $error = 'Pilih role terlebih dahulu.';
                } else {
                    $user = $this->userModel->findByUsername($username);

                    if (!$user || $user['password'] !== $password) {
                        $this->catatGagalLogin();
                        $error = 'Username atau password salah.';
                    } elseif ($user['role'] !== $role) {
                        $this->catatGagalLogin();
                        $error = 'Role yang dipilih tidak sesuai dengan akun.';
                    } elseif ($user['role'] === 'guru' && empty($user['id_guru'])) {
                        $error = 'Akun guru ini belum terhubung ke data guru.';
                    } elseif ($user['role'] === 'siswa' && empty($user['id_siswa'])) {
                        $error = 'Akun siswa ini belum terhubung ke data siswa.';
                    } else {
                        unset($_SESSION['login_attempts'], $_SESSION['login_lock_until']);
                        login_user($user);
                        flash('success', 'Selamat datang, ' . $user['nama_lengkap'] . '.');
                        redirect('index.php?action=' . Auth::dashboardAction());
                    }
                }
            }
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid($_POST['csrf_token'] ?? null)) {
            redirect('index.php?action=' . Auth::dashboardAction());
        }

        logout_user();
        session_start();
        flash('success', 'Anda sudah keluar.');
        redirect('index.php?action=login');
    }

    private function catatGagalLogin(): void
    {
        $attempts = (int) ($_SESSION['login_attempts'] ?? 0) + 1;
        $_SESSION['login_attempts'] = $attempts;

        if ($attempts >= 5) {
            $_SESSION['login_attempts'] = 0;
            $_SESSION['login_lock_until'] = time() + 60;
        }

        usleep(250000);
    }
}
