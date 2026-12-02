<?php
require_once __DIR__ . '/config/auth_guard.php';

if (isset($_SESSION['user_id'], $_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: ' . BASE_URL . '/admin/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . '/siswa/dashboard.php');
    }
    exit;
}

header('Location: ' . BASE_URL . '/auth/login.php');
exit;
