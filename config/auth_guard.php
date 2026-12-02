<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/db.php';

/**
 * Helper escape output HTML untuk mencegah XSS
 */
function e(?string $str): string
{
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Set flash message satu kali tampil
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type, // 'success' | 'error' | 'warning'
        'message' => $message,
    ];
}

function get_flash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

/**
 * Proteksi halaman wajib login
 */
function require_login(): void
{
    if (!isset($_SESSION['user_id'], $_SESSION['role'])) {
        set_flash('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        header('Location: ' . BASE_URL . '/auth/login.php');
        exit;
    }
}

/**
 * Proteksi halaman khusus role tertentu ('siswa' atau 'admin')
 */
function require_role(string $allowed_role): void
{
    require_login();
    if ($_SESSION['role'] !== $allowed_role) {
        set_flash('error', 'Anda tidak memiliki hak akses ke halaman tersebut.');
        if ($_SESSION['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
        } else {
            header('Location: ' . BASE_URL . '/siswa/dashboard.php');
        }
        exit;
    }
}

/**
 * Redirect jika user sudah login (untuk halaman login/register)
 */
function redirect_if_authenticated(): void
{
    if (isset($_SESSION['user_id'], $_SESSION['role'])) {
        if ($_SESSION['role'] === 'admin') {
            header('Location: ' . BASE_URL . '/admin/dashboard.php');
        } else {
            header('Location: ' . BASE_URL . '/siswa/dashboard.php');
        }
        exit;
    }
}
